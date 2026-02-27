from django.urls import path
from django.contrib.auth.views import LoginView
from .views import SignupView, logout_view

urlpatterns = [
    path("login/", LoginView.as_view(template_name="registration/login.html"), name="login"),
    path("signup/", SignupView.as_view(), name="signup"),
    path("logout/", logout_view, name="logout"),
]
