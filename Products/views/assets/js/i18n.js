/** Products module FR/EN/AR translation service. */
class I18nService {
 static currentLang='fr';
 static translations={fr:typeof TRANSLATIONS_FR!=='undefined'?TRANSLATIONS_FR:{},en:typeof TRANSLATIONS_EN!=='undefined'?TRANSLATIONS_EN:{},ar:typeof TRANSLATIONS_AR!=='undefined'?TRANSLATIONS_AR:{}};
 static initialized=false; static observer=null;
 static init(){
  if(this.initialized)return; this.initialized=true;
  let lang='fr'; try{const saved=localStorage.getItem('nutritunsi_lang');if(['fr','en','ar'].includes(saved))lang=saved;}catch(e){}
  document.addEventListener('click',e=>{const t=e.target instanceof Element?e.target:e.target.parentElement;const btn=t&&t.closest('.lang-btn,.lang-option-btn');if(!btn)return;const next=btn.getAttribute('data-lang');if(['fr','en','ar'].includes(next)){e.preventDefault();this.setLanguage(next);}});
  this.setLanguage(lang,false);
  if(document.body&&typeof MutationObserver!=='undefined'){
   this.observer=new MutationObserver(records=>records.forEach(r=>r.addedNodes.forEach(n=>{if(n.nodeType===Node.ELEMENT_NODE)this.translateTree(n);} )));
   this.observer.observe(document.body,{childList:true,subtree:true});
  }
  window.addEventListener('storage',e=>{if(e.key==='nutritunsi_lang'&&['fr','en','ar'].includes(e.newValue))this.setLanguage(e.newValue,false);});
 }
 static setLanguage(lang,persist=true){
  if(!['fr','en','ar'].includes(lang))return;this.currentLang=lang;
  if(persist){try{localStorage.setItem('nutritunsi_lang',lang);}catch(e){}}
  document.documentElement.lang=lang;document.documentElement.dir=lang==='ar'?'rtl':'ltr';
  this.translateTree(document.body);
  const titleEl=document.querySelector('title[data-i18n]');if(titleEl)document.title=this.t(titleEl.getAttribute('data-i18n'),document.title.split(' | ')[0])+' | NutriTunsi Terroir';
  document.querySelectorAll('.lang-btn,.lang-option-btn').forEach(btn=>{const active=btn.getAttribute('data-lang')===lang;btn.classList.toggle('active',active);btn.setAttribute('aria-pressed',active?'true':'false');});
  const display=document.getElementById('current-lang-display');if(display)display.textContent=lang.toUpperCase();
  window.dispatchEvent(new CustomEvent('nutritunsi:lang-changed',{detail:{lang}}));
 }
 static getLanguage(){return this.currentLang;}
 static t(key,fallback=''){const current=this.translations[this.currentLang]||{};const fr=this.translations.fr||{};return current[key]||fr[key]||fallback||key;}
 static localized(values){if(!values||typeof values!=='object')return values||'';return values[this.currentLang]||values.fr||'';}
 static translateTree(root){
  if(!root||root.nodeType!==Node.ELEMENT_NODE)return;
  [root,...root.querySelectorAll('*')].forEach(el=>{
   if(el.closest('[data-i18n-ignore],script,style,pre,code'))return;
   if(el.hasAttribute('data-language-fr-only')){el.hidden=this.currentLang!=='fr';return;}
   const localized=el.getAttribute('data-localized-'+this.currentLang);
   if(localized!==null){el.textContent=localized;}
   else {const key=el.getAttribute('data-i18n');if(key){const value=this.t(key,el.getAttribute('data-i18n-fallback')||'');const nodes=[...el.childNodes].filter(n=>n.nodeType===Node.TEXT_NODE&&n.textContent.trim());if(nodes.length===1)nodes[0].textContent=value;else if(nodes.length===0&&el.children.length===0)el.textContent=value;}}
   ['placeholder','title','aria-label','alt'].forEach(attr=>{const key=el.getAttribute('data-i18n-'+attr);if(key)el.setAttribute(attr,this.t(key,el.getAttribute(attr)||''));});
  });
 }
 static number(value){return new Intl.NumberFormat(this.currentLang==='ar'?'ar-TN':this.currentLang+'-TN').format(value);}
}
if(typeof window!=='undefined')window.I18nService=I18nService;
if(typeof document!=='undefined'){if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',()=>I18nService.init(),{once:true});else I18nService.init();}
if(typeof module!=='undefined'&&module.exports)module.exports=I18nService;
