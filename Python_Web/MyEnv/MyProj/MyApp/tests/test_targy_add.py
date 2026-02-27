from django.test import TestCase
from django.urls import reverse
from django.contrib.auth.models import User
from MyApp.models import Targy

class TargyAddViewTest(TestCase):

    def setUp(self):
        self.user = User.objects.create_user(username="admin", password="testpassword")
        self.url = reverse('targy_add')
        self.client.login(username='admin', password='testpassword')

    def test_targy_add_valid_data(self):
        data = {
            'nev': 'Laptop',
            'ar': 100000,
            'datum': 20231208,
            'targyKep': 'laptop.jpg',
            'leiras': 'Használt laptop',
        }
        response = self.client.post(self.url, data)
        self.assertEqual(response.status_code, 302)
        self.assertFalse(Targy.objects.filter(nev='Laptop').exists())