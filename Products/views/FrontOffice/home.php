<?php require_once __DIR__ . '/partials/i18n_helpers.php'; ?>
<main class="container" style="padding:2.5rem 1rem;">
 <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;">
  <h1 data-i18n="products_page_title">Produits du Terroir Tunisien</h1>
  <form method="GET" action="index.php" style="display:flex;gap:.5rem;"><input type="hidden" name="page" value="home"><input type="text" name="region" class="form-control" data-i18n-placeholder="products_region_placeholder" placeholder="Région (ex : Béja, Tozeur)" value="<?php echo htmlspecialchars($region??'',ENT_QUOTES,'UTF-8'); ?>"><button class="btn btn-primary" type="submit" data-i18n="common_filter">Filtrer</button></form>
 </div>
 <section class="card" style="padding:1.25rem;margin-bottom:1.5rem;">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
   <div><h2 style="margin:0 0 .25rem">Gestion des produits</h2><p style="margin:0;color:#52606d">Tout le monde peut ajouter, modifier ou supprimer un produit.</p></div>
   <button class="btn btn-primary" type="button" id="show-add-product">+ Ajouter un produit</button>
  </div>
  <form id="public-product-form" hidden style="margin-top:1.25rem;border-top:1px solid #e5e7eb;padding-top:1.25rem;">
   <input type="hidden" name="id" id="public-product-id">
   <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;">
    <label>Nom français<input class="form-control" name="name_fr" required maxlength="150"></label>
    <label>Nom anglais<input class="form-control" name="name_en" required maxlength="150"></label>
    <label>Nom arabe<input class="form-control" name="name_ar" required maxlength="150" dir="rtl"></label>
    <label>Producteur<select class="form-control" name="producer_id" required><?php foreach($producers as $producer): ?><option value="<?php echo (int)$producer['id']; ?>"><?php echo htmlspecialchars($producer['business_name'],ENT_QUOTES,'UTF-8'); ?></option><?php endforeach; ?></select></label>
    <label>Catégorie<select class="form-control" name="category"><option value="oils">Huiles</option><option value="spices">Épices</option><option value="cereals">Céréales</option><option value="fruits">Fruits</option><option value="honey">Miel</option><option value="artisanal">Artisanal</option><option value="other">Autre</option></select></label>
    <label>Prix (DT)<input class="form-control" type="number" name="price_dt" min="0" step="0.01" required></label>
    <label>Unité<input class="form-control" name="unit" maxlength="20" value="pièce" required></label>
    <label>URL image<input class="form-control" type="url" name="image_url" maxlength="500" placeholder="https://..."></label>
    <label style="display:flex;align-items:center;gap:.5rem"><input type="checkbox" name="in_stock" value="1" checked> Disponible en boutique</label>
    <label style="grid-column:1/-1">Description<textarea class="form-control" name="terroir_description" rows="3"></textarea></label>
   </div>
   <div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-top:1rem;">
    <button class="btn btn-primary" id="public-save-product" type="submit">Ajouter</button>
    <button class="btn btn-outline" id="public-cancel-product" type="button">Annuler</button>
    <span id="public-product-feedback" role="status" aria-live="polite"></span>
   </div>
  </form>
 </section>
 <?php if(empty($products)): ?><p class="card" style="padding:1.25rem" data-i18n="products_empty">Aucun produit trouvé pour cette région.</p><?php else: ?>
 <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem;">
 <?php foreach($products as $p):
 $productDescriptions = [
  1 => ['fr' => "Pressée à froid à partir d'olives Chetoui récoltées à la main dans les vergers historiques de Téboursouk.", 'en' => 'Cold-pressed from Chetoui olives hand-picked in the historic orchards of Téboursouk.', 'ar' => 'معصورة على البارد من زيتون الشّتوي المقطوف يدويًا من بساتين تبرسق العريقة.'],
  2 => ['fr' => 'Préparée avec des piments rouges de plein champ séchés au soleil et relevée à l’ail rose et graines de coriandre.', 'en' => 'Made with sun-dried field-grown red peppers, seasoned with pink garlic and coriander seeds.', 'ar' => 'محضّرة بفلفل أحمر مزروع في الحقول ومجفف تحت الشمس، مع الثوم الوردي وبذور الكزبرة.'],
  3 => ['fr' => 'Récoltées dans les oasis séculaires du Jérid, naturellement translucides et moelleuses sans conservateurs.', 'en' => 'Harvested in the centuries-old oases of Jérid; naturally translucent and soft, with no preservatives.', 'ar' => 'محصودة من واحات الجريد العريقة، شفافة وطريّة بطبيعتها ومن دون مواد حافظة.'],
  4 => ['fr' => 'Céréale ancestrale du Nord-Ouest tunisien, idéale en soupe ou substitut léger à la semoule.', 'en' => 'An ancient grain from north-west Tunisia, ideal for soups or as a lighter alternative to semolina.', 'ar' => 'حبوب تقليدية من الشمال الغربي التونسي، مناسبة للشوربة أو كبديل خفيف للسميد.'],
  5 => ['fr' => 'Distillation traditionnelle à la vapeur d’eau de bigaradiers du Cap Bon.', 'en' => 'Traditionally steam-distilled from bitter orange blossoms in Cap Bon.', 'ar' => 'مقطّر بالطريقة التقليدية بالبخار من زهر النارنج في الوطن القبلي.'],
  6 => ['fr' => 'Butiné par les abeilles indigènes dans le maquis préservé de la dorsale tunisienne.', 'en' => 'Collected by native bees among the protected wild shrubs of Tunisia’s central mountain range.', 'ar' => 'يجمعه النحل المحلي من الغطاء النباتي البري المحمي في الظهرية التونسية.']
 ];
 $description = $productDescriptions[(int)$p['id']] ?? null;
 ?><article class="card" style="overflow:hidden;">
  <img src="<?php echo htmlspecialchars($p['image_url']?:'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=600&q=80',ENT_QUOTES,'UTF-8'); ?>" alt="" style="width:100%;height:180px;object-fit:cover;">
  <div style="padding:1.25rem;"><span class="badge" style="background:#e8f5e9;color:#174C35;padding:.2rem .6rem;border-radius:999px;font-size:.78rem;"<?php echo nt_attrs(nt_place($p['region'])); ?>><?php echo htmlspecialchars($p['region'],ENT_QUOTES,'UTF-8'); ?></span>
   <?php $pn = nt_product_name($p); ?><h3 style="margin:.5rem 0"<?php echo nt_attrs($pn); ?>><?php echo htmlspecialchars($pn['fr'],ENT_QUOTES,'UTF-8'); ?></h3>
   <?php if ($description): ?><p style="font-size:.88rem;color:#52606d" data-localized-fr="<?php echo htmlspecialchars($description['fr'],ENT_QUOTES,'UTF-8'); ?>" data-localized-en="<?php echo htmlspecialchars($description['en'],ENT_QUOTES,'UTF-8'); ?>" data-localized-ar="<?php echo htmlspecialchars($description['ar'],ENT_QUOTES,'UTF-8'); ?>"><?php echo htmlspecialchars($description['fr'],ENT_QUOTES,'UTF-8'); ?></p><?php elseif (!empty($p['terroir_description'])): ?><p data-language-fr-only style="font-size:.88rem;color:#52606d"><?php echo htmlspecialchars($p['terroir_description'],ENT_QUOTES,'UTF-8'); ?></p><?php endif; ?>
   <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:.5rem;margin-top:.85rem;font-weight:700;color:#174C35;"><span><?php
    $unitTranslations = [
        'bouteille 750ml' => ['fr' => 'bouteille 750ml', 'en' => '750 ml bottle', 'ar' => 'قارورة 750 مل'],
        'pot 350g' => ['fr' => 'pot 350g', 'en' => '350 g jar', 'ar' => 'مرطبان 350 غ'],
        'boîte 1kg' => ['fr' => 'boîte 1kg', 'en' => '1 kg box', 'ar' => 'علبة 1 كغ'],
        'paquet 1kg' => ['fr' => 'paquet 1kg', 'en' => '1 kg pack', 'ar' => 'كيس 1 كغ'],
        'flacon 250ml' => ['fr' => 'flacon 250ml', 'en' => '250 ml bottle', 'ar' => 'قارورة 250 مل'],
        'pot 500g' => ['fr' => 'pot 500g', 'en' => '500 g jar', 'ar' => 'مرطبان 500 غ']
    ];
    $unit = $p['unit'] ?? '';
    $units = $unitTranslations[$unit] ?? ['fr' => $unit, 'en' => $unit, 'ar' => $unit];
    ?><bdi><?php echo htmlspecialchars((string)$p['price_dt'], ENT_QUOTES, 'UTF-8'); ?> <span<?php echo nt_attrs(['fr' => 'DT', 'en' => 'TND', 'ar' => 'د.ت']); ?>>DT</span></bdi> / <span data-localized-fr="<?php echo htmlspecialchars($units['fr'], ENT_QUOTES, 'UTF-8'); ?>" data-localized-en="<?php echo htmlspecialchars($units['en'], ENT_QUOTES, 'UTF-8'); ?>" data-localized-ar="<?php echo htmlspecialchars($units['ar'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($units['fr'], ENT_QUOTES, 'UTF-8'); ?></span></span><?php $prn = nt_producer((int)$p['producer_id'], $p['producer_name']); ?><span style="font-weight:400;font-size:.85rem"<?php echo nt_attrs($prn); ?>><?php echo htmlspecialchars($prn['fr'],ENT_QUOTES,'UTF-8'); ?></span></div>
   <div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-top:1rem;">
    <button type="button" class="btn btn-outline public-edit-product" data-product="<?php echo htmlspecialchars(json_encode($p,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),ENT_QUOTES,'UTF-8'); ?>">Modifier</button>
    <button type="button" class="btn btn-outline public-delete-product" data-id="<?php echo (int)$p['id']; ?>" style="border-color:#dc2626;color:#dc2626">Supprimer</button>
   </div>
  </div></article><?php endforeach; ?></div><?php endif; ?>
</main>
<script>
(() => {
 const form=document.getElementById('public-product-form');
 const feedback=document.getElementById('public-product-feedback');
 const token=<?php echo json_encode($csrfToken); ?>;
 const defaultImage='https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=600&q=80';
 const reset=()=>{form.reset();document.getElementById('public-product-id').value='';document.getElementById('public-save-product').textContent='Ajouter';feedback.textContent='';};
 document.getElementById('show-add-product').addEventListener('click',()=>{reset();form.hidden=!form.hidden;form.scrollIntoView({behavior:'smooth',block:'start'});});
 document.getElementById('public-cancel-product').addEventListener('click',()=>{reset();form.hidden=true;});
 document.querySelectorAll('.public-edit-product').forEach(btn=>btn.addEventListener('click',()=>{
  const product=JSON.parse(btn.dataset.product);
  ['name_fr','name_en','name_ar','producer_id','category','price_dt','unit','image_url','terroir_description'].forEach(k=>form.elements[k].value=product[k]??'');
  form.elements.in_stock.checked=Number(product.in_stock)===1;
  document.getElementById('public-product-id').value=product.id;
  document.getElementById('public-save-product').textContent='Enregistrer les modifications';
  form.hidden=false;form.scrollIntoView({behavior:'smooth',block:'start'});
 }));
 form.addEventListener('submit',async e=>{
  e.preventDefault();const data=Object.fromEntries(new FormData(form));data.in_stock=form.elements.in_stock.checked?1:0;
  if(!data.image_url)data.image_url=defaultImage;
  const action=document.getElementById('public-product-id').value?'update':'add';
  try{const response=await fetch('index.php?api='+action,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':token},body:JSON.stringify(data)});const result=await response.json();if(!response.ok||!result.success)throw new Error(result.message||'Une erreur est survenue.');location.reload();}
  catch(error){feedback.textContent=error.message;}
 });
 document.querySelectorAll('.public-delete-product').forEach(btn=>btn.addEventListener('click',async()=>{
  if(!confirm('Supprimer définitivement ce produit de la base de données ?'))return;
  try{const response=await fetch('index.php?api=delete',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':token},body:JSON.stringify({id:btn.dataset.id})});const result=await response.json();if(!response.ok||!result.success)throw new Error(result.message||'Une erreur est survenue.');location.reload();}
  catch(error){alert(error.message);}
 }));
})();
</script>
