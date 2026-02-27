from django.test import TestCase
from django.contrib.auth.models import User
from MyApp.models import Targy
from django.urls import reverse

class TargyLicitViewTest(TestCase):

    def setUp(self):
        self.user = User.objects.create_user(username="regular", password="testpassword")
        self.targy = Targy.objects.create(
            nev='Laptop',
            ar=100000,
            datum=20231208,
            targyKep='laptop.jpg',
            leiras='Használt laptop',
            status=Targy.LICIT,
            targyId = 19
        )
        self.client.login(username='regular', password='testpassword')

    def test_licit_invalid_amount(self):
        data = {
            'licit_osszeg': 90000  # Ez kisebb, mint a minimális licit
        }
        response = self.client.post(reverse('targy_licit', args=[self.targy.targyId]), data, follow=True)
        self.assertEqual(response.status_code, 200)  # Átirányítás hibaüzenettel
        self.assertTrue(response, "A minimális licit: 100001 Ft")

    def test_licit_valid(self):
        data = {
            'licit_osszeg': 110000  # Ez nagyobb, mint a minimális licit
        }
        response = self.client.post(reverse('targy_licit', args=[self.targy.targyId]), data)
        self.assertEqual(response.status_code, 302)  # Átirányítás sikeres licitálás után
        self.targy.refresh_from_db()
        self.assertEqual(self.targy.legar, 110000)
