from django.db import models

class Dolgozo(models.Model):
    dolgozoNev = models.CharField(max_length=100)
    kep = models.CharField(max_length=200)  # ide az URL vagy fájlút kerül
    szoveg = models.TextField()
    email = models.TextField(max_length=254)
    role = models.TextField()

    class Meta:
        managed = False
        db_table = 'dolgozok'  # a létező tábla neve

    def __str__(self):
        return self.dolgozoNev

class Targy(models.Model):
    targyId = models.IntegerField(primary_key=True)
    nev = models.CharField(max_length=100, unique=True)
    ar = models.IntegerField()
    datum = models.IntegerField()
    targyKep = models.CharField(max_length=255, blank=True, null=True)
    leiras = models.TextField()

    NEW = 'NEW'
    LICIT = 'LICIT'
    SOLD = 'SOLD'

    STATUS_CHOICES = [
        ('NEW', 'uj'),
        ('LICIT', 'liciten'),
        ('SOLD', 'elkelt'),
    ]

    status = models.CharField(max_length=10, choices=STATUS_CHOICES, default='NEW')
    licitalo = models.TextField(max_length=255, null=True)
    legar = models.IntegerField(null=True)

    class Meta:
        managed = True
        db_table = 'targyak'

    def save(self, *args, **kwargs):
        if self._state.adding and self.legar is None:
            self.legar = self.ar
        super().save(*args, **kwargs)

    def __str__(self):
        return self.nev

    
class Licit(models.Model):
    id = models.IntegerField(primary_key=True)
    targy = models.TextField()
    user = models.TextField(null=True)
    ara = models.IntegerField()
    datum = models.IntegerField()
    status = models.TextField()

    class Meta:
        managed = True
        db_table = 'licit'

    def __str__(self):
        return self.targy
