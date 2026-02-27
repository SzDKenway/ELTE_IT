from django.urls import path
from . import views

urlpatterns = [
    path("", views.intro, name="intro"),
    path("elerhetosegek/", views.elerhetosegek, name="elerhetosegek"),
    path("munkatarsak/", views.munkatarsak, name="munkatarsak"),
    path("targyak/", views.targyak, name="targyak"),
    path("teszt404/", views.test_404),

    # Admin műveletek
    path("targy/delete/<int:targyId>/", views.targy_delete, name="targy_delete"),
    path("targy/add/", views.targy_add, name="targy_add"),
    path("targy/status/<int:targyId>/", views.targy_status_valtas, name="targy_status_valtas"),
    path("targy/licit/<int:id>/", views.targy_licit, name="targy_licit"),
    path('licitelt_targyak/', views.licitelt_targyak, name='licitelt_targyak'),
    path("targy/edit/<int:targyId>/", views.targy_edit, name="targy_edit"),
]
