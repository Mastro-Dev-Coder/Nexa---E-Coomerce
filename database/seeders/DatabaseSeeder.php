<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo@nexa.it'],
            ['name' => 'Mario Rossi', 'password' => 'password', 'is_admin' => false]
        );

        User::updateOrCreate(
            ['email' => 'admin@nexa.it'],
            ['name' => 'Admin Nexa', 'password' => 'password', 'is_admin' => true]
        );

        $categories = collect([
            ['name' => 'Elettronica', 'slug' => 'elettronica', 'icon' => 'headphones', 'sort_order' => 1],
            ['name' => 'Informatica', 'slug' => 'informatica', 'icon' => 'laptop', 'sort_order' => 2],
            ['name' => 'Casa', 'slug' => 'casa', 'icon' => 'home', 'sort_order' => 3],
            ['name' => 'Moda', 'slug' => 'moda', 'icon' => 'shirt', 'sort_order' => 4],
            ['name' => 'Sport', 'slug' => 'sport', 'icon' => 'dumbbell', 'sort_order' => 5],
            ['name' => 'Bellezza', 'slug' => 'bellezza', 'icon' => 'sparkles', 'sort_order' => 6],
        ])->keyBy('slug');

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }

        $categories = Category::query()->get()->keyBy('slug');

        $products = [
            [
                'category' => 'elettronica',
                'name' => 'Cuffie over-ear Aurora NC-700',
                'slug' => 'cuffie-aurora-nc-700',
                'brand' => 'Auratech',
                'short_description' => 'Cancellazione attiva del rumore, 40 ore di autonomia e audio Hi-Res.',
                'description' => 'Le Aurora NC-700 uniscono padiglioni in memory foam e un sistema di cancellazione attiva a quattro microfoni. La modalità trasparenza ti lascia in contatto con ciò che ti circonda, mentre il codec LDAC conserva ogni dettaglio dei tuoi brani preferiti.',
                'features' => ['Cancellazione attiva del rumore adattiva', '40 ore di autonomia con ricarica rapida USB-C', 'Bluetooth 5.4 multipoint e codec LDAC', 'Custodia rigida da viaggio inclusa'],
                'price' => 149.90, 'compare_price' => 199.90, 'stock' => 24, 'image' => 'cuffie-aurora-nc-700.jpg',
                'is_featured' => true, 'is_deal' => true,
            ],
            [
                'category' => 'elettronica',
                'name' => 'Smartwatch Pulse Fit 5',
                'slug' => 'smartwatch-pulse-fit-5',
                'brand' => 'Pulse',
                'short_description' => 'GPS integrato, cardiofrequenzimetro e 14 giorni di autonomia.',
                'description' => 'Pulse Fit 5 tiene traccia di allenamenti, sonno e recupero con sensori di ultima generazione. Il display AMOLED da 1,4" resta leggibile anche sotto il sole e la cassa da 5 ATM resiste a pioggia, sudore e nuotate.',
                'features' => ['GPS a doppia frequenza', 'Oltre 120 modalità sportive', 'Autonomia fino a 14 giorni', 'Resistenza all\'acqua 5 ATM'],
                'price' => 129.00, 'compare_price' => 159.00, 'stock' => 32, 'image' => 'smartwatch-pulse-fit-5.jpg',
                'is_featured' => true, 'is_deal' => false,
            ],
            [
                'category' => 'casa',
                'name' => 'Macchina per caffè Barista Pro',
                'slug' => 'macchina-caffe-barista-pro',
                'brand' => 'CasaViva',
                'short_description' => 'Macinacaffè in acciaio, pressione 20 bar e lancia per il latte.',
                'description' => 'Un espresso da bar direttamente in cucina. Barista Pro macina i chicchi al momento con macine in acciaio coniche, controlla la temperatura del gruppo erogatore e ti guida nella preparazione con un display intuitivo.',
                'features' => ['Macinacaffè conico integrato a 30 regolazioni', 'Pompa italiana da 20 bar', 'Lancia vapore per microschiuma', 'Serbatoio da 2 litri con filtro'],
                'price' => 249.00, 'compare_price' => 299.00, 'stock' => 12, 'image' => 'macchina-caffe-barista-pro.jpg',
                'is_featured' => true, 'is_deal' => true,
            ],
            [
                'category' => 'casa',
                'name' => 'Lampada da tavolo Lumen Arc',
                'slug' => 'lampada-lumen-arc',
                'brand' => 'Lumen',
                'short_description' => 'Luce LED regolabile, memoria di intensità e base touch.',
                'description' => 'Lumen Arc porta una luce calda e uniforme sulla scrivania. Il braccio snodato si regge in ogni posizione e il controllo touch permette di passare da luce da lettura a luce d\'atmosfera in un gesto.',
                'features' => ['Temperatura colore da 2700K a 6000K', 'Controllo touch con memoria', 'Braccio in alluminio snodato', 'Consumo massimo 12W'],
                'price' => 59.90, 'compare_price' => null, 'stock' => 40, 'image' => 'lampada-lumen-arc.jpg',
                'is_featured' => false, 'is_deal' => false,
            ],
            [
                'category' => 'moda',
                'name' => 'Sneakers Cloud Runner',
                'slug' => 'sneakers-cloud-runner',
                'brand' => 'Drift',
                'short_description' => 'Intersuola ammortizzata e tomaia in maglia traspirante.',
                'description' => 'Pensate per la corsa quotidiana e per chi passa ore in piedi. La tomaia in maglia tecnica si adatta al piede e l\'intersuola in schiuma reattiva restituisce energia a ogni passo.',
                'features' => ['Schiuma reattiva con drop 8 mm', 'Tomaia in maglia riciclata traspirante', 'Suola in gomma ad alta aderenza', 'Peso 248 g per scarpa'],
                'price' => 89.95, 'compare_price' => 119.95, 'stock' => 28, 'image' => 'sneakers-cloud-runner.jpg',
                'is_featured' => true, 'is_deal' => true,
            ],
            [
                'category' => 'moda',
                'name' => 'Zaino da viaggio Nomad 28L',
                'slug' => 'zaino-nomad-28l',
                'brand' => 'Nomad',
                'short_description' => 'Scomparto laptop 16", tessuto idroreppellente e schienale ergonomico.',
                'description' => 'Nomad 28L apre come una valigia per un accesso rapido ai bagagli. Il tessuto idroreppellente e le cuciture rinforzate lo rendono pronto per il lavoro e per il fine settimana fuori porta.',
                'features' => ['Scomparto imbottito per laptop fino a 16"', 'Apertura a valigia e tasca per scarpe', 'Schienale traspirante ergonomico', 'Tessuto idroreppellente riciclato'],
                'price' => 74.50, 'compare_price' => null, 'stock' => 35, 'image' => 'zaino-nomad-28l.jpg',
                'is_featured' => false, 'is_deal' => false,
            ],
            [
                'category' => 'sport',
                'name' => 'Tappetino yoga Zen Grip',
                'slug' => 'tappetino-yoga-zen-grip',
                'brand' => 'Zen',
                'short_description' => '6 mm di spessore, superficie antiscivolo e cintura inclusa.',
                'description' => 'Zen Grip offre una base stabile anche nelle posizioni più dinamiche. La schiuma a doppia densità protegge articolazioni e ginocchia, e il materiale TPE è privo di lattice e facile da pulire.',
                'features' => ['Doppia densità, 6 mm di spessore', 'Superficie antiscivolo su entrambi i lati', 'Materiale TPE senza lattice', 'Cintura e borsa incluse'],
                'price' => 39.90, 'compare_price' => null, 'stock' => 50, 'image' => 'tappetino-yoga-zen-grip.jpg',
                'is_featured' => false, 'is_deal' => false,
            ],
            [
                'category' => 'sport',
                'name' => 'Borraccia termica Thermo 750',
                'slug' => 'borraccia-thermo-750',
                'brand' => 'Thermo',
                'short_description' => 'Acciaio inox a doppia parete: 12 ore caldo, 24 ore freddo.',
                'description' => 'Thermo 750 mantiene la temperatura a lungo con l\'isolamento sottovuoto a doppia parete. Il coperchio a tenuta è pensato per lo zaino e il tappo scorrevole si apre con una mano sola.',
                'features' => ['Isolamento sottovuoto in acciaio 18/8', '12 ore bevande calde, 24 ore fredde', 'Tappo a tenuta anti-goccia', 'Priva di BPA, adatta al lavastoviglie'],
                'price' => 27.90, 'compare_price' => 34.90, 'stock' => 60, 'image' => 'borraccia-thermo-750.jpg',
                'is_featured' => true, 'is_deal' => true,
            ],
            [
                'category' => 'bellezza',
                'name' => 'Siero vitamina C Glow',
                'slug' => 'siero-vitamina-c-glow',
                'brand' => 'GlowLab',
                'short_description' => '15% di vitamina C pura con acido ialuronico.',
                'description' => 'Glow illumina la pelle spenta e uniforma il colorito. La formula combina vitamina C stabilizzata, acido ialuronico a basso peso molecolare e vitamina E in un siero leggero che si assorbe in pochi secondi.',
                'features' => ['15% di vitamina C stabilizzata', 'Acido ialuronico e vitamina E', 'Texture leggera non grassa', 'Vegan e senza profumo aggiunto'],
                'price' => 32.50, 'compare_price' => null, 'stock' => 45, 'image' => 'siero-vitamina-c-glow.jpg',
                'is_featured' => false, 'is_deal' => false,
            ],
            [
                'category' => 'bellezza',
                'name' => 'Asciugacapelli Airflow Ionic',
                'slug' => 'asciugacapelli-airflow-ionic',
                'brand' => 'Airflow',
                'short_description' => 'Motore brushless, tecnologia ionica e diffusore incluso.',
                'description' => 'Airflow Ionic asciuga più in fretta con 1600W di potenza e un flusso d\'aria concentrato. Il motore brushless è silenzioso e la tecnologia ionica riduce l\'effetto crespo.',
                'features' => ['Motore brushless ad alta velocità', 'Tecnologia ionica anticrespo', '3 temperature e 2 velocità', 'Diffusore e concentratore inclusi'],
                'price' => 79.00, 'compare_price' => 99.00, 'stock' => 18, 'image' => 'asciugacapelli-airflow-ionic.jpg',
                'is_featured' => false, 'is_deal' => true,
            ],
            [
                'category' => 'informatica',
                'name' => 'Tastiera meccanica Strike RGB 75%',
                'slug' => 'tastiera-strike-rgb',
                'brand' => 'Strike',
                'short_description' => 'Switch hot-swap, wireless triplo e struttura in alluminio.',
                'description' => 'Strike RGB unisce un formato compatto al 75% e una scocca in alluminio lavorato. Gli switch sono hot-swap, quindi puoi cambiarli senza saldature, e la connessione tripla copre USB-C, Bluetooth e 2,4 GHz.',
                'features' => ['Formato 75% con rotella per il volume', 'Switch hot-swap prelubrificati', 'Connessione tripla: USB-C, Bluetooth, 2,4 GHz', 'Batteria da 4000 mAh'],
                'price' => 109.90, 'compare_price' => 139.90, 'stock' => 22, 'image' => 'tastiera-strike-rgb.jpg',
                'is_featured' => true, 'is_deal' => false,
            ],
            [
                'category' => 'informatica',
                'name' => 'Monitor ViewPro 27" 4K',
                'slug' => 'monitor-viewpro-27',
                'brand' => 'ViewPro',
                'short_description' => '4K UHD, 98% DCI-P3 e USB-C con 90W di ricarica.',
                'description' => 'ViewPro 27 porta il 4K UHD sulla scrivania con una fedeltà cromatica pensata per creativi. Il dock USB-C ricarica il laptop con 90W e il supporto regolabile in altezza si inclina e ruota.',
                'features' => ['Pannello IPS 4K UHD da 27"', '98% DCI-P3 e HDR10', 'USB-C con Power Delivery 90W', 'Supporto regolabile in altezza e pivot'],
                'price' => 349.00, 'compare_price' => 429.00, 'stock' => 9, 'image' => 'monitor-viewpro-27.png',
                'is_featured' => true, 'is_deal' => false,
            ],
        ];

        $reviewsByCategory = [
            'elettronica' => [
                ['Giulia B.', 5, 'Qualità sorprendente', 'Consegna rapida e prodotto impeccabile. La qualità costruttiva è superiore al prezzo pagato.'],
                ['Marco T.', 4, 'Molto soddisfatto', 'Funziona esattamente come descritto. Unico appunto: la confezione poteva essere più curata.'],
                ['Sara P.', 5, 'Lo consiglio', 'Dopo tre settimane di uso quotidiano posso dire che vale ogni euro. Assistenza clienti molto disponibile.'],
                ['Luca M.', 4, 'Ottimo rapporto qualità prezzo', 'Batteria e materiali ottimi. Il manuale in italiano è un plus gradito.'],
            ],
            'informatica' => [
                ['Andrea C.', 5, 'Setup completato', 'Facile da configurare e molto solido. Perfetto per lavorare tutto il giorno.'],
                ['Elena R.', 5, 'Superiore alle aspettative', 'Ottima resa dei colori e finiture curate. Spedizione arrivata un giorno prima.'],
                ['Paolo G.', 4, 'Buon acquisto', 'Fa quello che promette. Un piccolo aggiornamento firmware e va alla grande.'],
                ['Chiara V.', 4, 'Consigliato', 'Qualità alta, imballaggio sicuro. Toglierei solo qualche cavo superfluo dalla confezione.'],
            ],
            'casa' => [
                ['Marta F.', 5, 'Una gioia quotidiana', 'Design elegante e uso semplicissimo. Ha migliorato la mia routine di ogni mattina.'],
                ['Davide S.', 5, 'Materiali eccellenti', 'Si sente la cura nei dettagli. Facile da pulire e molto silenzioso.'],
                ['Ilaria N.', 4, 'Bello e funzionale', 'Esattamente come in foto. Le dimensioni sono perfette per una cucina piccola.'],
                ['Fabio L.', 4, 'Buon prodotto', 'Robusto e ben fatto. Il libretto istruzioni potrebbe essere più chiaro.'],
            ],
            'moda' => [
                ['Francesca D.', 5, 'Comodissime', 'Le uso tutti i giorni, comode dal primo minuto. Taglia precisa.'],
                ['Stefano B.', 4, 'Bel materiale', 'Tessuto resistente e cuciture curate. Colore fedele alla foto.'],
                ['Alessia M.', 5, 'Promosso', 'Capiente il giusto e molto comodo da portare. Ottimo per il weekend.'],
                ['Nicola R.', 4, 'Soddisfatto', 'Buon acquisto, spedizione veloce. Prenderei una taglia in più la prossima volta.'],
            ],
            'sport' => [
                ['Valentina G.', 5, 'Perfetto per l\'allenamento', 'Ottima aderenza anche con le mani sudate. Si arrotola facilmente.'],
                ['Simone A.', 5, 'Tiene la temperatura', 'Ghiaccio ancora intero dopo una giornata al sole. Ottima tenuta.'],
                ['Roberta E.', 4, 'Buona qualità', 'Materiali piacevoli al tatto e nessun odore all\'apertura.'],
                ['Giorgio P.', 4, 'Funzionale', 'Fa il suo lavoro bene. Mi sarebbe piaciuta una custodia in più.'],
            ],
            'bellezza' => [
                ['Beatrice L.', 5, 'Pelle più luminosa', 'Dopo due settimane la pelle è visibilmente più uniforme. Non unge.'],
                ['Irene C.', 5, 'Delicato ed efficace', 'Profumo neutro e assorbimento rapido. Adatto alla mia pelle sensibile.'],
                ['Martina S.', 4, 'Buon siero', 'Texture piacevole, risultati graduali. Il flacone è più piccolo di quanto immaginassi.'],
                ['Greta F.', 4, 'Lo ricomprerei', 'Idrata bene e si assorbe in fretta. Buon rapporto qualità prezzo.'],
            ],
        ];

        foreach ($products as $data) {
            $category = $categories[$data['category']];

            $product = Product::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'brand' => $data['brand'],
                    'short_description' => $data['short_description'],
                    'description' => $data['description'],
                    'features' => $data['features'],
                    'price' => $data['price'],
                    'compare_price' => $data['compare_price'],
                    'stock' => $data['stock'],
                    'image' => $data['image'],
                    'is_featured' => $data['is_featured'],
                    'is_deal' => $data['is_deal'],
                ]
            );

            $product->reviews()->delete();

            foreach ($reviewsByCategory[$data['category']] as $index => [$author, $rating, $title, $body]) {
                Review::create([
                    'product_id' => $product->id,
                    'author' => $author,
                    'rating' => $rating,
                    'title' => $title,
                    'body' => $body,
                    'created_at' => now()->subDays(($index + 1) * 4),
                    'updated_at' => now()->subDays(($index + 1) * 4),
                ]);
            }

            $stats = $product->reviews()->selectRaw('avg(rating) as avg_rating, count(*) as total')->first();

            $product->update([
                'rating' => round((float) $stats->avg_rating, 1),
                'reviews_count' => (int) $stats->total,
            ]);
        }
    }
}
