<?php
/** Shared FR/EN/AR labels for database values (regions, cities, producer names, currency). */
if (!function_exists('nt_attrs')) {
    function nt_attrs(array $v): string {
        $out = '';
        foreach (['fr', 'en', 'ar'] as $l) {
            $out .= ' data-localized-' . $l . '="' . htmlspecialchars((string)($v[$l] ?? $v['fr'] ?? ''), ENT_QUOTES, 'UTF-8') . '"';
        }
        return $out;
    }
    function nt_place(?string $name): array {
        static $places = [
            'Béja' => ['en' => 'Béja', 'ar' => 'باجة'],
            'Téboursouk' => ['en' => 'Téboursouk', 'ar' => 'تبرسق'],
            'Nabeul' => ['en' => 'Nabeul', 'ar' => 'نابل'],
            'Tozeur' => ['en' => 'Tozeur', 'ar' => 'توزر'],
            'Degache' => ['en' => 'Degache', 'ar' => 'دقاش'],
            'Siliana' => ['en' => 'Siliana', 'ar' => 'سليانة'],
            'Cap Bon' => ['en' => 'Cap Bon', 'ar' => 'الوطن القبلي'],
            'Ariana & Tebourba' => ['en' => 'Ariana & Tebourba', 'ar' => 'أريانة وطبربة'],
            'Îles Kerkennah' => ['en' => 'Kerkennah Islands', 'ar' => 'جزر قرقنة'],
            'Sidi Bouzid' => ['en' => 'Sidi Bouzid', 'ar' => 'سيدي بوزيد'],
            'Gabès' => ['en' => 'Gabès', 'ar' => 'قابس'],
            'Tunisie' => ['en' => 'Tunisia', 'ar' => 'تونس'],
        ];
        $name = (string)$name;
        return ['fr' => $name] + ($places[$name] ?? ['en' => $name, 'ar' => $name]);
    }
    function nt_producer(int $id, ?string $fallback): array {
        static $names = [
            1 => ['fr' => 'Domaine Belhadj - Huile d’Olive de Téboursouk', 'en' => 'Belhadj Estate - Téboursouk Olive Oil', 'ar' => 'ضيعة بالحاج - زيت زيتون تبرسق'],
            2 => ['fr' => 'Coopérative Féminine de Nabeul - Harissa du Terroir', 'en' => 'Nabeul Women’s Cooperative - Local Harissa', 'ar' => 'التعاونية النسائية بنابل - هريسة محلية'],
            3 => ['fr' => 'Palmeraies Durables de Tozeur - Dattes Deglet Nour', 'en' => 'Tozeur Sustainable Palm Groves - Deglet Nour Dates', 'ar' => 'واحات توزر المستدامة - تمور دقلة نور'],
        ];
        return $names[$id] ?? ['fr' => (string)$fallback, 'en' => (string)$fallback, 'ar' => (string)$fallback];
    }
    function nt_product_name(array $p): array {
        static $ar = [1 => 'زيت زيتون بكر ممتاز محمي التسمية من تبرسق', 2 => 'هريسة تقليدية مجففة تحت شمس نابل', 3 => 'دقلة نور بيولوجية على عرجونها من توزر', 4 => 'دشيشة شعير بلدي من باجة', 5 => 'ماء زهر أصيل مقطّر من نابل', 6 => 'عسل جبلي بري بإكليل الجبل والزعتر من سليانة'];
        $fr = (string)($p['name_fr'] ?? '');
        return ['fr' => $fr, 'en' => (string)($p['name_en'] ?? $fr), 'ar' => $ar[(int)($p['id'] ?? 0)] ?? (string)($p['name_ar'] ?? $fr)];
    }
}
