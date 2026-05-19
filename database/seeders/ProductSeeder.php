<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::truncate();
        Category::truncate();

        // 🗂 KATEQORİYALAR
        $sorbalar = Category::create(['name' => 'Şorbalar']);
        $salatlar = Category::create(['name' => 'Salatlar']);
        $pizzalar = Category::create(['name' => 'Pizzalar']);
        $burgerler = Category::create(['name' => 'Burgerlər']);
        $fastfood = Category::create(['name' => 'Fast Food']);
        $kabablar = Category::create(['name' => 'Kabablar']);
        $deniz = Category::create(['name' => 'Dəniz Məhsulları']);
        $desertler = Category::create(['name' => 'Desertlər']);
        $soyuqIckiler = Category::create(['name' => 'Soyuq İçkilər']);
        $istiIckiler = Category::create(['name' => 'İsti İçkilər']);
        $souslar = Category::create(['name' => 'Souslar']);

        // 🥣 1. ŞORBALAR
        Product::create([
            'category_id' => $sorbalar->id, 'name' => 'Mərci Şorbası', 'price' => 4.00,
            'image' => 'https://images.unsplash.com/photo-1547592165-e1d17f1a0655?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Limon və xırtıldayan çörək (suxari) ilə servis edilən klassik mərci şorbası.'
        ]);
        Product::create([
            'category_id' => $sorbalar->id, 'name' => 'Toyuq Şorbası', 'price' => 5.00,
            'image' => 'https://images.unsplash.com/photo-1603105037880-880cd4edfb0d?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Təzə göyərti, kök və didilmiş toyuq əti ilə bulyonda bişirilmiş ev şorbası.'
        ]);
        Product::create([
            'category_id' => $sorbalar->id, 'name' => 'Tomat Şorbası', 'price' => 4.50,
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Qızardılmış suxari və rəndələnmiş parmezan pendiri ilə qaynar tomat şorbası.'
        ]);
        Product::create([
            'category_id' => $sorbalar->id, 'name' => 'Göbələk Krem Şorbası', 'price' => 5.50,
            'image' => 'https://images.unsplash.com/photo-1602881917760-7379db593981?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Təzə göbələk, qaymaq və xüsusi ədviyyatların harmoniyası.'
        ]);
        Product::create([
            'category_id' => $sorbalar->id, 'name' => 'Düşbərə', 'price' => 6.00,
            'image' => 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Xırda bükülmüş quzu əti xəmirləri təbii bulyonda, quru nanə və sirkə ilə.'
        ]);

        // 🥗 2. SALATLAR
        Product::create([
            'category_id' => $salatlar->id, 'name' => 'Sezar Salatı (Toyuqlu)', 'price' => 9.80,
            'image' => 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Toyuq filesi, aysberq kahı, parmezan pendiri, çeri pomidoru və xüsusi sezar sousu.'
        ]);
        Product::create([
            'category_id' => $salatlar->id, 'name' => 'Sezar Salatı (Krevetli)', 'price' => 14.50,
            'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Qızardılmış krevetlər, parmezan, aysberq kahı və xırtıldayan suxarilər.'
        ]);
        Product::create([
            'category_id' => $salatlar->id, 'name' => 'Yunan Salatı', 'price' => 7.50,
            'image' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Təzə pomidor, xiyar, qara zeytun, feta pendiri, qırmızı soğan və zeytun yağı.'
        ]);
        Product::create([
            'category_id' => $salatlar->id, 'name' => 'Manqal Salatı', 'price' => 6.50,
            'image' => 'https://images.unsplash.com/photo-1621510456681-23a23ecb545b?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Közlənmiş badımcan, bibər, pomidor, təzə göyərtilər və zeytun yağı.'
        ]);
        Product::create([
            'category_id' => $salatlar->id, 'name' => 'Paytaxt Salatı', 'price' => 7.00,
            'image' => 'https://images.unsplash.com/photo-1624462966581-bc6d768cbce5?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Qaynadılmış tərəvəzlər, toyuq əti, yumurta, turşu xiyar və mayonez.'
        ]);

        // 🍕 3. PİZZALAR
        Product::create([
            'category_id' => $pizzalar->id, 'name' => 'Marqarita Pizza', 'price' => 12.50,
            'image' => 'https://images.unsplash.com/photo-1604068549290-dea0e4a305ca?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Xüsusi mozzarella pendiri, təzə tomat sousu və reyhan yarpaqları.'
        ]);
        Product::create([
            'category_id' => $pizzalar->id, 'name' => 'Pepperoni Pizza', 'price' => 15.00,
            'image' => 'https://images.unsplash.com/photo-1628840042765-356cda07504e?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Bol pepperoni kolbasası, mozzarella pendiri və ətirli tomat sousu.'
        ]);
        Product::create([
            'category_id' => $pizzalar->id, 'name' => 'Vegetarian Pizza', 'price' => 13.00,
            'image' => 'https://images.unsplash.com/photo-1571066811602-71683a3f680d?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Rəngli bibərlər, göbələk, zeytun, şirin qarğıdalı, pomidor və mozzarella.'
        ]);
        Product::create([
            'category_id' => $pizzalar->id, 'name' => 'Dörd Pendirli Pizza', 'price' => 16.50,
            'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Mozzarella, Qorqonzola, Parmezan və Cheddar pendirlərinin möhtəşəm miksi.'
        ]);
        Product::create([
            'category_id' => $pizzalar->id, 'name' => 'Miks Pizza (Ali Paşa)', 'price' => 18.00,
            'image' => 'https://images.unsplash.com/photo-1590947132387-155cc02f3212?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Toyuq filesi, salam, göbələk, qara zeytun, şirin qarğıdalı və bol pendir.'
        ]);
        Product::create([
            'category_id' => $pizzalar->id, 'name' => 'Barbekü Toyuqlu Pizza', 'price' => 16.00,
            'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Qızardılmış toyuq dilimləri, qırmızı soğan, mozzarella və BBQ sousu.'
        ]);

        // 🍔 4. BURGERLƏR
        Product::create([
            'category_id' => $burgerler->id, 'name' => 'Klassik Burger', 'price' => 8.50,
            'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=600&q=80',
            'desc' => '150qr sulu dana əti köftəsi, xiyar turşusu, pomidor, kahı və burger sousu.'
        ]);
        Product::create([
            'category_id' => $burgerler->id, 'name' => 'BBQ Çizburger', 'price' => 10.50,
            'image' => 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Eridilmiş cheddar pendiri, karamelizə olunmuş soğan, dana əti və BBQ sousu.'
        ]);
        Product::create([
            'category_id' => $burgerler->id, 'name' => 'Double Çizburger', 'price' => 13.50,
            'image' => 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?auto=format&fit=crop&w=600&q=80',
            'desc' => 'İkiqat dana əti köftəsi, ikiqat cheddar pendiri, turşu və ev üsulu sous.'
        ]);
        Product::create([
            'category_id' => $burgerler->id, 'name' => 'Çiken Burger', 'price' => 8.00,
            'image' => 'https://images.unsplash.com/photo-1625813506062-0aeb1d7a094b?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Xırtıldayan panko ununda qızardılmış toyuq filesi, kahı, mayonez.'
        ]);
        Product::create([
            'category_id' => $burgerler->id, 'name' => 'Acılı Şef Burger', 'price' => 12.00,
            'image' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Dana əti, acılı xalapeno bibəri, cheddar pendiri və tüstülü şef sousu.'
        ]);

        // 🍟 5. FAST FOOD
        Product::create([
            'category_id' => $fastfood->id, 'name' => 'Kartof Fri', 'price' => 3.50,
            'image' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Xırtıldayan, qızılı rəngdə qızardılmış incə kartof dilimləri.'
        ]);
        Product::create([
            'category_id' => $fastfood->id, 'name' => 'Kənd Sayğısı Kartof', 'price' => 4.00,
            'image' => 'https://images.unsplash.com/photo-1518013431117-eb1465fa5752?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Qabığı ilə xüsusi ədviyyat qarışığında qızardılmış kənd kartofu.'
        ]);
        Product::create([
            'category_id' => $fastfood->id, 'name' => 'Toyuq Naqqetsləri (6 ədəd)', 'price' => 5.50,
            'image' => 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Xırtıldayan qoruyucu qatda qızardılmış yumşaq toyuq filesi tikələri.'
        ]);
        Product::create([
            'category_id' => $fastfood->id, 'name' => 'Soğan Halqaları (8 ədəd)', 'price' => 4.50,
            'image' => 'https://images.unsplash.com/photo-1639024471283-267a3fc775a3?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Xüsusi xəmirdə batırılıb qızardılmış dadlı soğan halqaları.'
        ]);
        Product::create([
            'category_id' => $fastfood->id, 'name' => 'Mocarella Çubuqları (5 ədəd)', 'price' => 6.50,
            'image' => 'https://images.unsplash.com/photo-1531749668029-2db88e4b76ce?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Xırtıldayan qat daxilində uzanan eridilmiş mocarella pendiri.'
        ]);

        // 🍢 6. KABABLAR
        Product::create([
            'category_id' => $kabablar->id, 'name' => 'Adana Kabab', 'price' => 14.00,
            'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Ədviyyatlı quzu qiyməsi, lavaş, sumaxlı soğan və közlənmiş tərəvəzlər.'
        ]);
        Product::create([
            'category_id' => $kabablar->id, 'name' => 'Lülə Kabab', 'price' => 13.00,
            'image' => 'https://images.unsplash.com/photo-1603360946369-dc9bb6258143?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Klassik üslubda kömür alovunda bişirilmiş quzu əti lüləsi.'
        ]);
        Product::create([
            'category_id' => $kabablar->id, 'name' => 'Tikə Kabab', 'price' => 15.50,
            'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Xüsusi sousda marinad olunmuş quzu ətindən tikə kababı.'
        ]);
        Product::create([
            'category_id' => $kabablar->id, 'name' => 'Toyuq Kababı', 'price' => 11.00,
            'image' => 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Kömür alovunda qızardılmış sümüksüz, şirəli toyuq tikələri.'
        ]);
        Product::create([
            'category_id' => $kabablar->id, 'name' => 'Antrikot Kababı', 'price' => 17.00,
            'image' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Sümüklü quzu qabırğası, manqalda xüsusi dad ilə qızardılmış.'
        ]);

        // 🐟 7. DƏNİZ MƏHSULLARI
        Product::create([
            'category_id' => $deniz->id, 'name' => 'Qızılbalıq Steyki', 'price' => 24.50,
            'image' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Manqalda qızardılmış təzə qızılbalıq filesi, yanında narşərab ilə.'
        ]);
        Product::create([
            'category_id' => $deniz->id, 'name' => 'Krevet Tava', 'price' => 19.00,
            'image' => 'https://images.unsplash.com/photo-1559742811-824289528584?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Kərə yağında, sarımsaq və kərəviz ilə sote edilmiş şirəli krevetlər.'
        ]);
        Product::create([
            'category_id' => $deniz->id, 'name' => 'Forel Balığı (Bütöv)', 'price' => 16.00,
            'image' => 'https://images.unsplash.com/photo-1534604973900-c43ab4c2e0ab?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Kömürdə və ya tavada qızardılmış bütöv çay foreli, limonla.'
        ]);

        // 🍰 8. DESERTLƏR
        Product::create([
            'category_id' => $desertler->id, 'name' => 'Şokoladlı Sufle', 'price' => 5.50,
            'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=600&q=80',
            'desc' => 'İstixana üsulu axıcı şokolad, yanında vanilli dondurma topu ilə.'
        ]);
        Product::create([
            'category_id' => $desertler->id, 'name' => 'San Sebastian Çizkeyk', 'price' => 7.00,
            'image' => 'https://images.unsplash.com/photo-1524351199679-46cddf530c04?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Üstü yanıq, içi yumşaq krem teksturalı məşhur ispan çizkeyki.'
        ]);
        Product::create([
            'category_id' => $desertler->id, 'name' => 'Tiramisu', 'price' => 6.50,
            'image' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Maskarpone pendiri və qəhvə aromatlı italyan deserti.'
        ]);
        Product::create([
            'category_id' => $desertler->id, 'name' => 'Ballı Tort (Medovik)', 'price' => 5.00,
            'image' => 'https://images.unsplash.com/photo-1606890737304-57a1ca8a5b62?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Təbii bal qatları və xüsusi karamel kremi ilə hazırlanmış klassik tort.'
        ]);

        // 🥤 9. SOYUQ İÇKİLƏR
        Product::create([
            'category_id' => $soyuqIckiler->id, 'name' => 'Coca-Cola 330ml', 'price' => 2.00,
            'image' => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Buz kimi sərinləşdirici qutuda Coca-Cola.'
        ]);
        Product::create([
            'category_id' => $soyuqIckiler->id, 'name' => 'Fanta 330ml', 'price' => 2.00,
            'image' => 'https://images.unsplash.com/photo-1624517452488-04869289c4ca?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Portaxal dadlı qazlı sərinləşdirici içki.'
        ]);
        Product::create([
            'category_id' => $soyuqIckiler->id, 'name' => 'Klassik Ev Limonadı', 'price' => 4.50,
            'image' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Təzə sıxılmış limon, təbii nanə yarpaqları və qırılmış buz.'
        ]);
        Product::create([
            'category_id' => $soyuqIckiler->id, 'name' => 'Buzlu Qəhvə (Ice Latte)', 'price' => 5.00,
            'image' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Soyuq süd, espresso və istəyə uyğun karamel/vanil siropu.'
        ]);
        Product::create([
            'category_id' => $soyuqIckiler->id, 'name' => 'Sirab / Badamlı 500ml', 'price' => 1.50,
            'image' => 'https://images.unsplash.com/photo-1608885898957-a599fb18de37?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Qazlı və ya qazsız yerli premium mineral su.'
        ]);

        // ☕ 10. İSTİ İÇKİLƏR
        Product::create([
            'category_id' => $istiIckiler->id, 'name' => 'Kapuçino', 'price' => 4.50,
            'image' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Təzə üyüdülmüş espresso çəyirdəkləri və qaynar süd köpüyü.'
        ]);
        Product::create([
            'category_id' => $istiIckiler->id, 'name' => 'Americano', 'price' => 3.80,
            'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Espresso və isti suyun klassik birləşməsi, sərt qəhvəsevərlər üçün.'
        ]);
        Product::create([
            'category_id' => $istiIckiler->id, 'name' => 'Azərbaycan Çayı (Dəst)', 'price' => 5.00,
            'image' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Zərif ətirli çay, yanında limon dilimləri ilə.'
        ]);
        Product::create([
            'category_id' => $istiIckiler->id, 'name' => 'Yaşıl Çay', 'price' => 4.00,
            'image' => 'https://images.unsplash.com/photo-1564890369478-c92815a5578f?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Antioksidantlarla zəngin, sakitləşdirici jasminli yaşıl çay.'
        ]);

        // 🥫 11. SOUSLAR
        Product::create([
            'category_id' => $souslar->id, 'name' => 'Ketçup', 'price' => 0.80,
            'image' => 'https://images.unsplash.com/photo-1607305387299-a3d9611cd46f?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Klassik dadlı şirin tomat sousu.'
        ]);
        Product::create([
            'category_id' => $souslar->id, 'name' => 'Mayonez', 'price' => 0.80,
            'image' => 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Klassik hamar teksturalı mayonez.'
        ]);
        Product::create([
            'category_id' => $souslar->id, 'name' => 'Sarımsaqlı Mayonez', 'price' => 1.00,
            'image' => 'https://images.unsplash.com/photo-1614357062404-b952b7571a06?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Təzə sarımsaq və incə göyərtilərlə zənginləşdirilmiş ev üsulu ağ sous.'
        ]);
        Product::create([
            'category_id' => $souslar->id, 'name' => 'BBQ Sous', 'price' => 1.00,
            'image' => 'https://images.unsplash.com/photo-1524351199679-46cddf530c04?auto=format&fit=crop&w=600&q=80',
            'desc' => 'Tüstü aromatlı, hisə verilmiş qatı barbekü sousu.'
        ]);
    }
}