<?php require_once __DIR__ . '/partials/i18n_helpers.php'; ?>
<main class="container" style="padding:2.5rem 1rem;">
 <h1 data-i18n="producers_page_title">Nos Producteurs du Terroir</h1>
 <?php if(empty($producers)): ?><p class="card" style="padding:1.25rem" data-i18n="producers_empty">Aucun producteur disponible.</p><?php else: ?>
 <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:1.25rem;margin-top:1.5rem;">
 <?php foreach($producers as $pr):
 $producerBios = [
  1 => ['fr' => 'Oléiculteurs passionnés produisant une huile d’olive extra vierge AOP riche en polyphénols antioxydants.', 'en' => 'Passionate olive growers producing PDO extra virgin olive oil, naturally rich in antioxidant polyphenols.', 'ar' => 'منتجون شغوفون بزراعة الزيتون وإنتاج زيت زيتون بكر ممتاز محميّ التسمية، غنيّ بمركبات البوليفينول المضادة للأكسدة.'],
  2 => ['fr' => 'Groupement artisanal perpétuant le séchage au soleil et le broyage à la meule des piments baklouti.', 'en' => 'An artisan cooperative preserving the traditional sun-drying and stone-grinding of Baklouti peppers.', 'ar' => 'تعاونية حرفية تحافظ على تقاليد تجفيف فلفل البقلوطي تحت الشمس وطحنه بالرّحى.'],
  3 => ['fr' => 'Dattes biologiques cultivées en oasis étagée traditionnelle avec gestion raisonnée de l’eau.', 'en' => 'Organic dates grown in traditional multi-level oases using responsible water management.', 'ar' => 'تمور عضوية تُزرع في واحات تقليدية متعددة الطبقات مع ترشيد استعمال المياه.']
 ];
 $bio = $producerBios[(int)$pr['id']] ?? null;
 ?><div class="card" style="padding:1.25rem;"><?php $bn = nt_producer((int)$pr['id'], $pr['business_name']); $c = nt_place($pr['city']); $r = nt_place($pr['region']); $loc = ['fr' => $c['fr'].', '.$r['fr'], 'en' => $c['en'].', '.$r['en'], 'ar' => $c['ar'].'، '.$r['ar']]; ?><h3<?php echo nt_attrs($bn); ?>><?php echo htmlspecialchars($bn['fr'],ENT_QUOTES,'UTF-8'); ?></h3><p style="font-size:.85rem;color:#23834F;font-weight:600"<?php echo nt_attrs($loc); ?>><?php echo htmlspecialchars($loc['fr'],ENT_QUOTES,'UTF-8'); ?></p><?php if($bio): ?><p style="font-size:.9rem;color:#52606d" data-localized-fr="<?php echo htmlspecialchars($bio['fr'],ENT_QUOTES,'UTF-8'); ?>" data-localized-en="<?php echo htmlspecialchars($bio['en'],ENT_QUOTES,'UTF-8'); ?>" data-localized-ar="<?php echo htmlspecialchars($bio['ar'],ENT_QUOTES,'UTF-8'); ?>"><?php echo htmlspecialchars($bio['fr'],ENT_QUOTES,'UTF-8'); ?></p><?php elseif(!empty($pr['bio'])): ?><p data-language-fr-only style="font-size:.9rem;color:#52606d"><?php echo htmlspecialchars($pr['bio'],ENT_QUOTES,'UTF-8'); ?></p><?php endif; ?></div><?php endforeach; ?></div><?php endif; ?>
</main>
