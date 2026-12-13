<main class="container" style="padding:2.5rem 1rem;">
 <h1 data-i18n="seasonal_page_title">Calendrier Saisonnier Tunisien</h1>
 <?php if(empty($seasonal)): ?><p class="card" style="padding:1.25rem" data-i18n="seasonal_empty">Aucun produit saisonnier disponible.</p><?php else: ?>
 <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem;margin-top:1.5rem;">
 <?php foreach($seasonal as $s):
 $ecoTips = [
  1 => ['fr' => 'Consommez les feuilles en infusion dépurative du foie.', 'en' => 'Use the leaves to prepare an herbal infusion traditionally enjoyed after meals.', 'ar' => 'يمكن استعمال الأوراق لتحضير منقوع عشبي يُشرب تقليديًا بعد الوجبات.'],
  2 => ['fr' => 'Utilisez les zestes séchés pour parfumer vos tisanes.', 'en' => 'Use dried orange zest to add aroma to herbal teas.', 'ar' => 'استعمل قشور البرتقال المجففة لإضفاء نكهة على شاي الأعشاب.'],
  3 => ['fr' => 'Pêche durable au gargoulette respectueuse des fonds marins.', 'en' => 'Choose sustainable fishing methods that protect the seabed.', 'ar' => 'اختَر طرق صيد مستدامة تحافظ على قاع البحر.'],
  4 => ['fr' => 'Conservez l’écorce blanche pour en faire une confiture anti-gaspi.', 'en' => 'Keep the white rind and turn it into a waste-reducing homemade jam.', 'ar' => 'احتفظ بالجزء الأبيض من القشرة لتحضّر منه مربّى وتقلّل هدر الطعام.'],
  5 => ['fr' => 'Les graines apportent du croquant dans vos salades de saison.', 'en' => 'Add the seeds to seasonal salads for a pleasant crunch.', 'ar' => 'أضف الحبوب إلى سلطات الموسم لمنحها قوامًا مقرمشًا.']
 ];
 $tip = $ecoTips[(int)$s['id']] ?? null;
 $recipeTranslations = ['Couscous complet au poisson' => ['en' => 'Whole-grain fish couscous', 'ar' => 'كسكسي كامل بالسمك'], 'Salade Tunisienne croquante' => ['en' => 'Crunchy Tunisian salad', 'ar' => 'سلطة تونسية مقرمشة']];
 $recipe = $recipeTranslations[$s['recommended_recipe_title'] ?? ''] ?? null;
 ?><div class="card" style="padding:1.25rem;">
  <span class="badge" style="background:#f0fdf4;color:#23834F;padding:.2rem .6rem;border-radius:999px" data-i18n="season_<?php echo htmlspecialchars(strtolower((string)$s['season']),ENT_QUOTES,'UTF-8'); ?>"><?php echo htmlspecialchars(ucfirst($s['season']),ENT_QUOTES,'UTF-8'); ?></span>
  <h3 style="margin:.5rem 0" data-localized-fr="<?php echo htmlspecialchars($s['name_fr']??'',ENT_QUOTES,'UTF-8'); ?>" data-localized-en="<?php echo htmlspecialchars($s['name_en']??$s['name_fr']??'',ENT_QUOTES,'UTF-8'); ?>" data-localized-ar="<?php echo htmlspecialchars($s['name_ar']??$s['name_fr']??'',ENT_QUOTES,'UTF-8'); ?>"><?php echo htmlspecialchars($s['name_fr']??'',ENT_QUOTES,'UTF-8'); ?></h3>
  <?php if($tip): ?><p style="font-size:.9rem;color:#52606d" data-localized-fr="<?php echo htmlspecialchars($tip['fr'],ENT_QUOTES,'UTF-8'); ?>" data-localized-en="<?php echo htmlspecialchars($tip['en'],ENT_QUOTES,'UTF-8'); ?>" data-localized-ar="<?php echo htmlspecialchars($tip['ar'],ENT_QUOTES,'UTF-8'); ?>"><?php echo htmlspecialchars($tip['fr'],ENT_QUOTES,'UTF-8'); ?></p><?php elseif(!empty($s['eco_tip'])): ?><p data-language-fr-only style="font-size:.9rem;color:#52606d"><?php echo htmlspecialchars($s['eco_tip'],ENT_QUOTES,'UTF-8'); ?></p><?php endif; ?>
  <?php if(!empty($s['recommended_recipe_title'])): ?><p style="font-size:.85rem;color:#174C35;margin-top:.5rem"><strong data-i18n="seasonal_recipe_idea">Idée recette :</strong> <?php if($recipe): ?><span data-localized-fr="<?php echo htmlspecialchars($s['recommended_recipe_title'],ENT_QUOTES,'UTF-8'); ?>" data-localized-en="<?php echo htmlspecialchars($recipe['en'],ENT_QUOTES,'UTF-8'); ?>" data-localized-ar="<?php echo htmlspecialchars($recipe['ar'],ENT_QUOTES,'UTF-8'); ?>"><?php echo htmlspecialchars($s['recommended_recipe_title'],ENT_QUOTES,'UTF-8'); ?></span><?php else: ?><span data-language-fr-only><?php echo htmlspecialchars($s['recommended_recipe_title'],ENT_QUOTES,'UTF-8'); ?></span><?php endif; ?></p><?php endif; ?>
 </div><?php endforeach; ?></div><?php endif; ?>
</main>
