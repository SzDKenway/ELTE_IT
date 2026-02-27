from django.shortcuts import render, redirect, get_object_or_404
from django.http import HttpResponse
from .models import Dolgozo, Targy, Licit
from django.core.paginator import Paginator
from django.contrib.auth.decorators import login_required, user_passes_test
from django.utils import timezone
from django.contrib import messages
from datetime import datetime

def index(request):
    return HttpResponse("Hello World")

def test_404(request):
    return render(request, '404.html', status=404)

# ---------------------- SEGÉD: JOGOSULTSÁG VÁLTOZÓK ----------------------
def get_permissions(request):
    is_admin = request.user.is_superuser
    is_arverezo = (
        request.user.groups.filter(name="arverezo").exists()
        if request.user.is_authenticated else False
    )
    return is_admin, is_arverezo

# ---------------------- KEZDŐOLDAL ----------------------
def intro(request):
    is_admin, is_arverezo = get_permissions(request)
    return render(request, 'intro.html', {
        "is_admin": is_admin,
        "is_arverezo": is_arverezo,
    })

# ---------------------- ELÉRHETŐSÉGEK ----------------------
def elerhetosegek(request):
    dolgozok = Dolgozo.objects.all()
    is_admin, is_arverezo = get_permissions(request)
    return render(request, 'elerhetosegek.html', {
        "dolgozok": dolgozok,
        "is_admin": is_admin,
        "is_arverezo": is_arverezo,
    })

# ---------------------- MUNKATÁRSAK ----------------------
def munkatarsak(request):
    dolgozok = Dolgozo.objects.all()
    is_admin, is_arverezo = get_permissions(request)
    return render(request, 'munkatarsak.html', {
        "dolgozok": dolgozok,
        "is_admin": is_admin,
        "is_arverezo": is_arverezo,
    })

# ---------------------- JOGOSULTSÁG ELLENŐRZÉS ----------------------
def is_admin_user(user):
    return user.is_superuser

# ---------------------- TÁRGYAK LISTÁZÁSA ----------------------
def targyak(request):

    # Bejelentkezett felhasználó → ne lássa a SOLD tárgyakat
    if request.user.is_authenticated:
        targyak_qs = list(Targy.objects.exclude(status="SOLD"))
    else:
        targyak_qs = list(Targy.objects.all())

    # Dátum formázás
    for targy in targyak_qs:
        if isinstance(targy.datum, int):
            s = str(targy.datum)
            if len(s) == 8:
                targy.formalt_datum = f"{s[:4]}.{s[4:6]}.{s[6:]}"
            else:
                targy.formalt_datum = str(targy.datum)
        else:
            targy.formalt_datum = targy.datum.strftime("%Y.%m.%d")

    # Jogosultságok
    is_admin, is_arverezo = get_permissions(request)

    # Lapozó
    paginator = Paginator(targyak_qs, 10)
    page_number = request.GET.get("page")
    targyak = paginator.get_page(page_number)

    return render(request, "targyak.html", {
        "targyak": targyak,
        "is_arverezo": is_arverezo,
        "is_admin": is_admin,
    })

# ---------------------- TÁRGY TÖRLÉS ----------------------
@login_required
@user_passes_test(is_admin_user)
def targy_delete(request, targyId):
    t = Targy.objects.get(targyId=targyId)
    t.delete()
    return redirect('targyak')

# ---------------------- TÁRGY HOZZÁADÁS ----------------------
@login_required
@user_passes_test(is_admin_user)
def targy_add(request):

    errors = []

    if request.method == "POST":
        nev = request.POST.get("nev")
        ar = request.POST.get("ar")
        datum = request.POST.get("datum")
        targyKep = request.POST.get("targyKep")
        leiras = request.POST.get("leiras")

        # Mezős validáció
        if not nev:
            errors.append("A tárgy neve kötelező.")
        if not ar:
            errors.append("Az ár kötelező.")
        if not datum:
            errors.append("A dátum kötelező.")
        if not targyKep:
            errors.append("A kép neve kötelező.")
        if not leiras:
            errors.append("A leírás kötelező.")

        # Ha nincs hiba → mentés
        if not errors:
            Targy.objects.create(
                nev=nev,
                ar=ar,
                datum=datum,
                targyKep=targyKep,
                leiras=leiras,
                status="NEW",
                legar=None,
                licitalo=None
            )
            return redirect("targyak")

    return render(request, "targy_add.html", {"errors": errors})

# ---------------------- TÁRGY STATUS MÓDOSÍTÁS ----------------------
@login_required
def targy_status_valtas(request, targyId):

    # Csak arvererzo vagy admin módosíthat
    if not request.user.groups.filter(name="arverezo").exists() and not request.user.is_superuser:
        return HttpResponse("Nincs jogosultság.", status=403)

    targy = get_object_or_404(Targy, targyId=targyId)

    uj_status = request.POST.get("status")

    # Csak LICIT vagy SOLD lehet
    if uj_status not in ["LICIT", "SOLD"]:
        return HttpResponse("Érvénytelen státusz.", status=400)

    targy.status = uj_status
    targy.save()

    # ✔ Ha elkelt → beírás a LICIT táblába
    if uj_status == "SOLD":

        # Dátum YYYYMMDD formában
        datum = int(timezone.now().strftime("%Y%m%d"))

        Licit.objects.create(
            targy=targy.nev,
            user=targy.licitalo,
            ara=targy.legar,
            datum=datum,
            status="SOLD"
        )

    return redirect("targyak")

# ---------------------- LICITÁLÁS ----------------------
@login_required
def targy_licit(request, id):
    targy = get_object_or_404(Targy, pk=id)

    # Csak liciten levő tárgyra lehessen licitálni
    if targy.status != Targy.LICIT:
        messages.error(request, "Erre a tárgyra jelenleg nem lehet licitálni.")
        return redirect("targyak")

    if request.method == "POST":
        try:
            licit_osszeg = int(request.POST.get("licit_osszeg"))
        except:
            messages.error(request, "Érvénytelen összeg.")
            return redirect("targyak")

        # Minimum licit
        if licit_osszeg <= targy.legar:
            messages.error(request, f"A minimális licit: {targy.legar + 1} Ft")
            return redirect("targyak")

        # Frissítjük a tárgy adatait
        targy.legar = licit_osszeg
        targy.licitalo = request.user.username
        targy.save()

        messages.success(request, "A licit sikeresen rögzítve!")
        return redirect("targyak")

    return redirect("targyak")

# ---------------------- LICITÁLT TÁRGYAK ----------------------
@login_required
def licitelt_targyak(request):
    # Csak a felhasználóhoz tartozó licitált tárgyakat jelenítjük meg
    licitelt_targyak = Licit.objects.filter(user=request.user)

    # Dátum formázás
    for licit in licitelt_targyak:
        if isinstance(licit.datum, int):
            s = str(licit.datum)
            if len(s) == 8:
                licit.formalt_datum = f"{s[:4]}.{s[4:6]}.{s[6:]}"
            else:
                licit.formalt_datum = str(licit.datum)
        else:
            licit.formalt_datum = licit.datum.strftime("%Y.%m.%d")

    is_admin, is_arverezo = get_permissions(request)

    return render(request, 'licitelt_targyak.html', {
        'licitelt_targyak': licitelt_targyak,
        "is_admin": is_admin,
        "is_arverezo": is_arverezo,
    })

#------------------------------------------------------------
@login_required
@user_passes_test(is_admin_user)
def targy_edit(request, targyId):

    targy = get_object_or_404(Targy, targyId=targyId)
    errors = []

    if request.method == "POST":
        nev = request.POST.get("nev")
        ar = request.POST.get("ar")
        datum = request.POST.get("datum")
        targyKep = request.POST.get("targyKep")
        leiras = request.POST.get("leiras")

        # Validáció
        if not nev:
            errors.append("A tárgy neve kötelező.")
        if not ar:
            errors.append("Az ár kötelező.")
        if not datum:
            errors.append("A dátum kötelező.")
        if not leiras:
            errors.append("A leírás kötelező.")

        if not errors:
            targy.nev = nev
            targy.ar = ar
            targy.datum = datum
            targy.targyKep = targyKep
            targy.leiras = leiras
            targy.save()
            return redirect("targyak")

    return render(request, "targy_edit.html", {
        "targy": targy,
        "errors": errors,
    })

