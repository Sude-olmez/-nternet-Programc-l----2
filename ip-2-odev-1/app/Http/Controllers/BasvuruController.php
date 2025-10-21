<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BasvuruController extends Controller
{
    public function kaydet(Request $request)
    {
        // 43 Form Elemanının Doğrulama Kuralları
        $validatedData = $request->validate([
            // 1. KİŞİSEL BİLGİLER (Örn: ad, email, telefon, password, date)
            'ad' => 'required|string|max:50',
            'soyad' => 'required|string|max:50',
            'tc_kimlik' => 'required|digits:11|unique:basvurular', // 11 haneli T.C. kimlik numarası
            'dogum_tarihi' => 'required|date|before:today',
            'email' => 'required|email|unique:basvurular',
            'telefon' => 'required|numeric|digits:10',
            'linkedin_url' => 'nullable|url',
            'medeni_durum' => 'required|in:bekar,evli,bosanmis',
            'cocuk_sayisi' => 'nullable|integer|min:0',
            'ehliyet_sinifi' => 'nullable|string|max:2',
            'adres' => 'required|string|max:500',
            'cinsiyet' => 'required|in:E,K',
            'sigara' => 'required|in:Evet,Hayır',
            'seyahat_engeli' => 'required|in:Yok,Var',
            'sifre' => 'required|string|min:6|confirmed', // 'sifre_tekrar' alanıyla eşleşmeli
            'sifre_tekrar' => 'required', // Laravel bunu otomatik kontrol eder

            // 2. EĞİTİM VE YETKİNLİK BİLGİLERİ (Örn: select, range, checkbox, radio)
            'egitim_seviyesi' => 'required|string',
            'okul_adi' => 'required|string|max:150',
            'not_ortalamasi' => 'nullable|numeric|min:0|max:4',
            'diller' => 'nullable|array', // Çoklu checkbox
            'ingilizce_seviyesi' => 'nullable|integer|min:1|max:10',
            'sinav_puani' => 'nullable|numeric|min:0',
            'yetkinlikler' => 'nullable|array', // Çoklu checkbox
            'askerlik_durumu' => 'required|in:Yapıldı,Tecilli,Muaf',
            'tecil_bitis' => 'nullable|date|after:today',

            // 3. İŞ/GÖRÜŞME VE EK BİLGİLER (Örn: file, time, color, hidden)
            'pozisyon' => 'required|string',
            'tecrube_yili' => 'required|integer|min:0',
            'maas_beklentisi' => 'required|integer|min:1000',
            'calisma_sekli' => 'required|array', // Çoklu checkbox (34-35)
            'randevu_saati' => 'nullable|date_format:H:i',
            'cv_dosyasi' => 'required|file|mimes:pdf,doc,docx|max:5120', // 5MB limit
            'favori_renk' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/', // Renk kodu formatı kontrolü
            'sabika' => 'required|in:Evet,Hayır',
            'neden_biz' => 'required|string|min:50|max:1000',
            'form_version' => 'required|in:1.0', // Hidden field
            'onay_kvkk' => 'accepted', // Checkbox'ın işaretli olduğunu kontrol eder
            'onay_sozlesme' => 'accepted', // Checkbox'ın işaretli olduğunu kontrol eder

        ],
            // İsteğe Bağlı: Özel Hata Mesajları
            [
                'tc_kimlik.digits' => 'T.C. Kimlik numarası 11 haneli olmalıdır.',
                'sifre.confirmed' => 'Şifreler birbirini tutmuyor.',
                'cv_dosyasi.mimes' => 'CV dosyası sadece PDF, DOC veya DOCX formatında olabilir.',
                'onay_kvkk.accepted' => 'KVKK aydınlatma metnini onaylamanız gerekmektedir.',
                'neden_biz.min' => 'Bu alan en az 50 karakter olmalıdır.',
            ]);

        // Tüm veriler doğruysa bu kısım çalışır (Başarılı Kayıt)
        // Burada veritabanı kaydı yapılabilir.

        return redirect('/')->with('success', 'Başvurunuz başarıyla alındı! Hata mesajı almadığınıza dikkat edin.');
    }
}
