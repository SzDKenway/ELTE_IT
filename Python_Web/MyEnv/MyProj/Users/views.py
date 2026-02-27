from django.shortcuts import render, redirect
from django.urls import reverse_lazy
from django.views.generic import CreateView
from django.contrib.auth.forms import UserCreationForm
from django.contrib.auth import logout

class SignupView(CreateView):
    form_class = UserCreationForm
    template_name = "registration/signup.html"
    success_url = reverse_lazy("login")

def logout_view(request):
    if request.method == "POST":
        next_url = request.POST.get("next") or request.GET.get("next") or "/"
        logout(request)
        return redirect(next_url)
    return redirect("/")
