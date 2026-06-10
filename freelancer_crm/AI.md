# Yapay Zeka Destek Raporu (AI.md)

Bu projede, mimari tasarım ve hata kontrolü süreçlerinde yapay zeka aracından (Gemini) faydalanılmıştır.

## Oturum 1: Fatura ve PDF Kısıtlaması

**Kullanıcı:** Projede harici PHP kütüphanesi kullanmak yasak ama faturayı PDF üretmem gerekiyor. Nasıl yapabilirim?
**AI:** PHP tarafında kütüphane kullanmak yerine frontend tabanlı bir çözüm üretebiliriz. CSS `@media print` kuralları içeren bir `invoice.php` tasarlayıp `window.print()` JavaScript tetikleyicisiyle kullanıcının sayfayı PDF olarak kaydetmesini sağlayabiliriz. Bu sayede sıfır bağımlılık ile süreç tamamlanır.
