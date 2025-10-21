<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İnsan Kaynakları Başvuru Formu (40+ Eleman)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Hata durumunda kırmızı kenarlık ve yazı */
        .is-invalid {
            border-color: #dc3545 !important;
        }
        .invalid-feedback {
            color: #dc3545;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <h1 class="text-center mb-5">İnsan Kaynakları Başvuru Formu</h1>

    <form method="POST" action="{{ route('basvuru.kaydet') }}" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">1. Kişisel ve İletişim Bilgileri</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="ad" class="form-label">Adınız</label>
                        <input type="text" class="form-control @error('ad') is-invalid @enderror" id="ad" name="ad" value="{{ old('ad') }}" required>
                        @error('ad')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="soyad" class="form-label">Soyadınız</label>
                        <input type="text" class="form-control @error('soyad') is-invalid @enderror" id="soyad" name="soyad" value="{{ old('soyad') }}" required>
                        @error('soyad')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="tc_kimlik" class="form-label">T.C. Kimlik No</label>
                        <input type="text" class="form-control @error('tc_kimlik') is-invalid @enderror" id="tc_kimlik" name="tc_kimlik" value="{{ old('tc_kimlik') }}" required>
                        @error('tc_kimlik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="dogum_tarihi" class="form-label">Doğum Tarihi</label>
                        <input type="date" class="form-control @error('dogum_tarihi') is-invalid @enderror" id="dogum_tarihi" name="dogum_tarihi" value="{{ old('dogum_tarihi') }}" required>
                        @error('dogum_tarihi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="email" class="form-label">E-Posta Adresi</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="telefon" class="form-label">Telefon Numarası</label>
                        <input type="number" class="form-control @error('telefon') is-invalid @enderror" id="telefon" name="telefon" value="{{ old('telefon') }}" placeholder="örn: 5321234567" required>
                        @error('telefon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="linkedin_url" class="form-label">LinkedIn Profil URL</label>
                        <input type="url" class="form-control @error('linkedin_url') is-invalid @enderror" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url') }}">
                        @error('linkedin_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="medeni_durum" class="form-label">Medeni Durum</label>
                        <select class="form-select @error('medeni_durum') is-invalid @enderror" id="medeni_durum" name="medeni_durum" required>
                            <option value="" selected disabled>Seçiniz</option>
                            <option value="bekar">Bekar</option>
                            <option value="evli">Evli</option>
                            <option value="bosanmis">Boşanmış</option>
                        </select>
                        @error('medeni_durum')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="cocuk_sayisi" class="form-label">Çocuk Sayısı</label>
                        <input type="number" class="form-control @error('cocuk_sayisi') is-invalid @enderror" id="cocuk_sayisi" name="cocuk_sayisi" value="{{ old('cocuk_sayisi', 0) }}" min="0">
                        @error('cocuk_sayisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="ehliyet_sinifi" class="form-label">Ehliyet Sınıfı</label>
                        <select class="form-select @error('ehliyet_sinifi') is-invalid @enderror" id="ehliyet_sinifi" name="ehliyet_sinifi">
                            <option value="" selected disabled>Seçiniz</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                        @error('ehliyet_sinifi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="adres" class="form-label">Açık Adresiniz</label>
                        <textarea class="form-control @error('adres') is-invalid @enderror" id="adres" name="adres" rows="3" required>{{ old('adres') }}</textarea>
                        @error('adres')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label d-block">Cinsiyet (12)</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('cinsiyet') is-invalid @enderror" type="radio" name="cinsiyet" id="erkek" value="E" required>
                            <label class="form-check-label" for="erkek">Erkek</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('cinsiyet') is-invalid @enderror" type="radio" name="cinsiyet" id="kadin" value="K">
                            <label class="form-check-label" for="kadin">Kadın</label>
                        </div>
                        @error('cinsiyet')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block">Sigara Kullanımı (13)</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('sigara') is-invalid @enderror" type="radio" name="sigara" id="sigara_evet" value="Evet" required>
                            <label class="form-check-label" for="sigara_evet">Evet</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('sigara') is-invalid @enderror" type="radio" name="sigara" id="sigara_hayir" value="Hayır">
                            <label class="form-check-label" for="sigara_hayir">Hayır</label>
                        </div>
                        @error('sigara')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block">Seyahat Engeli (14)</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('seyahat_engeli') is-invalid @enderror" type="radio" name="seyahat_engeli" id="seyahat_yok" value="Yok" required>
                            <label class="form-check-label" for="seyahat_yok">Yok</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('seyahat_engeli') is-invalid @enderror" type="radio" name="seyahat_engeli" id="seyahat_var" value="Var">
                            <label class="form-check-label" for="seyahat_var">Var</label>
                        </div>
                        @error('seyahat_engeli')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="sifre" class="form-label">Sisteme Giriş Şifresi</label>
                        <input type="password" class="form-control @error('sifre') is-invalid @enderror" id="sifre" name="sifre" required>
                        @error('sifre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="sifre_tekrar" class="form-label">Şifre Tekrar</label>
                        <input type="password" class="form-control @error('sifre_tekrar') is-invalid @enderror" id="sifre_tekrar" name="sifre_tekrar" required>
                        @error('sifre_tekrar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white">2. Eğitim ve Yetkinlik Bilgileri</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="egitim_seviyesi" class="form-label">En Yüksek Eğitim Seviyesi</label>
                        <select class="form-select @error('egitim_seviyesi') is-invalid @enderror" id="egitim_seviyesi" name="egitim_seviyesi" required>
                            <option value="" selected disabled>Seçiniz</option>
                            <option value="ilkokul">İlkokul</option>
                            <option value="lise">Lise</option>
                            <option value="onlisans">Önlisans</option>
                            <option value="lisans">Lisans</option>
                            <option value="yuksek_lisans">Yüksek Lisans</option>
                        </select>
                        @error('egitim_seviyesi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="okul_adi" class="form-label">Mezun Olunan Okul Adı</label>
                        <input type="text" class="form-control @error('okul_adi') is-invalid @enderror" id="okul_adi" name="okul_adi" value="{{ old('okul_adi') }}">
                        @error('okul_adi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="not_ortalamasi" class="form-label">Diploma Notu (4.0 Üzerinden)</label>
                        <input type="number" step="0.01" class="form-control @error('not_ortalamasi') is-invalid @enderror" id="not_ortalamasi" name="not_ortalamasi" value="{{ old('not_ortalamasi') }}" min="0" max="4">
                        @error('not_ortalamasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label d-block">Bildiğiniz Yabancı Diller (20-22)</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('diller') is-invalid @enderror" type="checkbox" name="diller[]" id="ingilizce" value="İngilizce">
                            <label class="form-check-label" for="ingilizce">İngilizce</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('diller') is-invalid @enderror" type="checkbox" name="diller[]" id="almanca" value="Almanca">
                            <label class="form-check-label" for="almanca">Almanca</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('diller') is-invalid @enderror" type="checkbox" name="diller[]" id="fransizca" value="Fransızca">
                            <label class="form-check-label" for="fransizca">Fransızca</label>
                        </div>
                        @error('diller')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="ingilizce_seviyesi" class="form-label">İngilizce Seviyesi (1-10) (23)</label>
                        <input type="range" class="form-range @error('ingilizce_seviyesi') is-invalid @enderror" min="1" max="10" step="1" id="ingilizce_seviyesi" name="ingilizce_seviyesi" value="{{ old('ingilizce_seviyesi', 5) }}">
                        @error('ingilizce_seviyesi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="sinav_puani" class="form-label">Yabancı Dil Sınav Puanı</label>
                        <input type="number" class="form-control @error('sinav_puani') is-invalid @enderror" id="sinav_puani" name="sinav_puani" value="{{ old('sinav_puani') }}" min="0">
                        @error('sinav_puani')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label d-block">Teknik Yetkinlikler (25-28)</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="yetkinlikler[]" id="msoffice" value="MS Office">
                            <label class="form-check-label" for="msoffice">MS Office (25)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="yetkinlikler[]" id="laravel" value="PHP/Laravel">
                            <label class="form-check-label" for="laravel">PHP/Laravel (26)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="yetkinlikler[]" id="htmlcss" value="HTML/CSS">
                            <label class="form-check-label" for="htmlcss">HTML/CSS (27)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="yetkinlikler[]" id="grafik" value="Grafik Tasarım">
                            <label class="form-check-label" for="grafik">Grafik Tasarım (28)</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label d-block">Askerlik Durumu (29)</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('askerlik_durumu') is-invalid @enderror" type="radio" name="askerlik_durumu" id="yapildi" value="Yapıldı" required>
                            <label class="form-check-label" for="yapildi">Yapıldı</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('askerlik_durumu') is-invalid @enderror" type="radio" name="askerlik_durumu" id="tecilli" value="Tecilli">
                            <label class="form-check-label" for="tecilli">Tecilli</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('askerlik_durumu') is-invalid @enderror" type="radio" name="askerlik_durumu" id="muaf" value="Muaf">
                            <label class="form-check-label" for="muaf">Muaf</label>
                        </div>
                        @error('askerlik_durumu')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tecil_bitis" class="form-label">Tecil Bitiş Tarihi (30)</label>
                        <input type="date" class="form-control @error('tecil_bitis') is-invalid @enderror" id="tecil_bitis" name="tecil_bitis" value="{{ old('tecil_bitis') }}">
                        @error('tecil_bitis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-warning text-dark">3. İş / Görüşme ve Ek Bilgiler</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="pozisyon" class="form-label">Başvurulan Pozisyon (31)</label>
                        <select class="form-select @error('pozisyon') is-invalid @enderror" id="pozisyon" name="pozisyon" required>
                            <option value="" selected disabled>Seçiniz</option>
                            <option value="yazilim">Yazılım Geliştirici</option>
                            <option value="tasarim">Tasarımcı</option>
                            <option value="ik">İnsan Kaynakları Uzmanı</option>
                        </select>
                        @error('pozisyon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="tecrube_yili" class="form-label">Toplam Tecrübe Yılı (32)</label>
                        <input type="number" class="form-control @error('tecrube_yili') is-invalid @enderror" id="tecrube_yili" name="tecrube_yili" value="{{ old('tecrube_yili', 0) }}" min="0">
                        @error('tecrube_yili')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="maas_beklentisi" class="form-label">Aylık Ücret Beklentisi (33)</label>
                        <input type="number" class="form-control @error('maas_beklentisi') is-invalid @enderror" id="maas_beklentisi" name="maas_beklentisi" value="{{ old('maas_beklentisi') }}" min="0">
                        @error('maas_beklentisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label d-block">Çalışma Şekli (34-35)</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="calisma_sekli[]" id="tam_zamanli" value="Tam Zamanlı">
                            <label class="form-check-label" for="tam_zamanli">Tam Zamanlı (34)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="calisma_sekli[]" id="yari_zamanli" value="Yarı Zamanlı">
                            <label class="form-check-label" for="yari_zamanli">Yarı Zamanlı (35)</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="randevu_saati" class="form-label">Görüşme Tercihi (Saat) (36)</label>
                        <input type="time" class="form-control @error('randevu_saati') is-invalid @enderror" id="randevu_saati" name="randevu_saati" value="{{ old('randevu_saati') }}">
                        @error('randevu_saati')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="cv_dosyasi" class="form-label">CV Yükle (PDF/DOC) (37)</label>
                        <input type="file" class="form-control @error('cv_dosyasi') is-invalid @enderror" id="cv_dosyasi" name="cv_dosyasi" required>
                        @error('cv_dosyasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="favori_renk" class="form-label">Favori Renginiz (38)</label>
                        <input type="color" class="form-control form-control-color @error('favori_renk') is-invalid @enderror" id="favori_renk" name="favori_renk" value="#0000ff">
                        @error('favori_renk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label d-block">Sabıka Kaydı Var mı? (39)</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('sabika') is-invalid @enderror" type="radio" name="sabika" id="sabika_evet" value="Evet" required>
                            <label class="form-check-label" for="sabika_evet">Evet</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('sabika') is-invalid @enderror" type="radio" name="sabika" id="sabika_hayir" value="Hayır">
                            <label class="form-check-label" for="sabika_hayir">Hayır</label>
                        </div>
                        @error('sabika')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="neden_biz" class="form-label">Neden Şirketimizde Çalışmak İstiyorsunuz? (40)</label>
                        <textarea class="form-control @error('neden_biz') is-invalid @enderror" id="neden_biz" name="neden_biz" rows="3" required>{{ old('neden_biz') }}</textarea>
                        @error('neden_biz')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <input type="hidden" name="form_version" value="1.0">

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input @error('onay_kvkk') is-invalid @enderror" type="checkbox" value="1" id="onay_kvkk" name="onay_kvkk" required>
                            <label class="form-check-label" for="onay_kvkk">
                                Kişisel Verilerin Korunması Aydınlatma Metni'ni okudum, onaylıyorum. (42)
                            </label>
                            @error('onay_kvkk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input @error('onay_sozlesme') is-invalid @enderror" type="checkbox" value="1" id="onay_sozlesme" name="onay_sozlesme" required>
                            <label class="form-check-label" for="onay_sozlesme">
                                Gizlilik ve Etik Sözleşmesi şartlarını kabul ediyorum. (43)
                            </label>
                            @error('onay_sozlesme')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-dark btn-lg w-100 mt-4">Başvuruyu Tamamla</button>

    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
