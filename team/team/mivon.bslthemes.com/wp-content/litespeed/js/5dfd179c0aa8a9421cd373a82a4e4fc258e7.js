(function(window,document,config){'use strict';if(!config||(!config.ga4Id&&!config.metaPixelId&&!config.googleAdsId&&!config.gtmId)){return}
var SESSION_KEY='bsl_envato_event_fired';var INTERACTION_EVENTS=['pointerdown','keydown','touchstart','scroll','mousemove'];var DELAY_MS=typeof config.delayMs==='number'?config.delayMs:3500;var thirdPartyStarted=!1;var delayTimer=null;window.dataLayer=window.dataLayer||[];function isEnvatoReferrer(referrer){return/(?:preview\.)?(?:themeforest|codecanyon|envato)\.(?:net|com|market)/i.test(referrer||'')}
function isEnvatoElementsRequest(){return/[?&]storefront=envato-elements(?:&|$)/i.test(window.location.search||'')}
function getCookieValue(name){var match=document.cookie.match(new RegExp('(?:^|; )'+name.replace(/[.$?*|{}()[\]\\/+^]/g,'\\$&')+'=([^;]*)'));return match?decodeURIComponent(match[1]):''}
function getPreviewSource(){if(isEnvatoElementsRequest()){return'envato_elements'}
if(isInIframe()||isEnvatoReferrer(document.referrer)){return'envato_market'}
if(config.previewSourceCookieName){var cookieSource=getCookieValue(config.previewSourceCookieName);if(cookieSource==='envato_elements'||cookieSource==='envato_market'){return cookieSource}}
if(config.previewSource==='envato_elements'||config.previewSource==='envato_market'){return config.previewSource}
return'envato_market'}
function isInIframe(){try{return window.self!==window.top}catch(error){return!0}}
function isEnvatoContext(){return!!(config.isEnvato||isEnvatoElementsRequest()||isEnvatoReferrer(document.referrer)||isInIframe())}
function hasEnvatoEventFired(){try{return window.sessionStorage.getItem(SESSION_KEY)==='1'}catch(error){return document.cookie.indexOf(SESSION_KEY+'=1')!==-1}}
function markEnvatoEventFired(){try{window.sessionStorage.setItem(SESSION_KEY,'1')}catch(error){var secure=window.location.protocol==='https:'?'; Secure':'';document.cookie=SESSION_KEY+'=1; path=/; SameSite=Lax'+secure}}
function setEnvatoCookie(){var secure=window.location.protocol==='https:'?'; Secure':'';document.cookie=config.cookieName+'=1; max-age='+config.cookieTtl+'; path=/; SameSite=None'+secure}
function setPreviewSourceCookie(source){if(!config.previewSourceCookieName||(source!=='envato_elements'&&source!=='envato_market')){return}
var existing=getCookieValue(config.previewSourceCookieName);if(existing==='envato_elements'&&source==='envato_market'){return}
var secure=window.location.protocol==='https:'?'; Secure':'';document.cookie=config.previewSourceCookieName+'='+source+'; max-age='+config.cookieTtl+'; path=/; SameSite=None'+secure}
function loadScript(src,callback){var script=document.createElement('script');script.async=!0;script.src=src;if(callback){script.onload=callback}
document.head.appendChild(script)}
function initMetaPixel(){if(!config.metaPixelId||window.__bslMetaPixelLoaded){return}
window.__bslMetaPixelLoaded=!0;if(!window.fbq){var n=window.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!window._fbq){window._fbq=n}
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[]}
loadScript('../../connect.facebook.net/en_US/fbevents.js',function(){window.fbq('init',config.metaPixelId);window.fbq('track','PageView')})}
function ensureGtag(){window.gtag=window.gtag||function(){window.dataLayer.push(arguments)};return window.gtag}
function grantAdConsent(){if(window.__bslAdConsentSet){return}
window.__bslAdConsentSet=!0;ensureGtag()('consent','default',{ad_storage:'granted',ad_user_data:'granted',ad_personalization:'granted'})}
function loadGoogleAds(){if(!config.googleAdsId||window.__bslGoogleAdsLoaded){return}
window.__bslGoogleAdsLoaded=!0;loadScript('https://www.googletagmanager.com/gtag/js?id='+encodeURIComponent(config.googleAdsId),function(){var gtag=ensureGtag();gtag('js',new Date());grantAdConsent();gtag('set','cookie_flags','SameSite=None;Secure');gtag('config',config.googleAdsId)})}
function trackMetaEnvatoEvent(previewSource){if(!window.fbq||!config.metaPixelId){return}
window.fbq('trackCustom','EnvatoDemoView',{demo_theme:config.demoTheme,demo_host:config.demoHost,preview_source:previewSource,in_iframe:isInIframe()})}
function pushEnvatoEvent(method){var previewSource=getPreviewSource();window.dataLayer.push({event:'envato_demo_view',preview_source:previewSource,traffic_source:previewSource,demo_theme:config.demoTheme,demo_host:config.demoHost,in_iframe:isInIframe(),envato_referrer:document.referrer||'',detection_method:method})}
function trackEnvatoEvent(method,useGtag){if(!isEnvatoContext()||hasEnvatoEventFired()){return!1}
var previewSource=getPreviewSource();setPreviewSourceCookie(previewSource);markEnvatoEventFired();pushEnvatoEvent(method);if(useGtag&&window.gtag){window.gtag('event','envato_demo_view',{preview_source:previewSource,traffic_source:previewSource,demo_theme:config.demoTheme,demo_host:config.demoHost,in_iframe:isInIframe(),envato_referrer:document.referrer||'',detection_method:method})}
trackMetaEnvatoEvent(previewSource);return!0}
function notifyServerHit(){if(!config.enableServerFallback||!config.serverHitUrl||!config.hasApiSecret){return}
window.fetch(config.serverHitUrl,{method:'POST',credentials:'same-origin',keepalive:!0,headers:{'Content-Type':'application/json'},body:JSON.stringify({demo_theme:config.demoTheme,in_iframe:isInIframe()})}).catch(function(){return null})}
function loadGtag(method){if(window.__bslGtagLoaded){return}
window.__bslGtagLoaded=!0;notifyServerHit();loadScript('https://www.googletagmanager.com/gtag/js?id='+encodeURIComponent(config.ga4Id),function(){window.gtag=window.gtag||function(){window.dataLayer.push(arguments)};window.gtag('js',new Date());window.gtag('consent','default',{analytics_storage:'granted',ad_storage:config.googleAdsId?'granted':'denied',ad_user_data:config.googleAdsId?'granted':'denied',ad_personalization:config.googleAdsId?'granted':'denied'});window.__bslAdConsentSet=!0;window.gtag('set','cookie_flags','SameSite=None;Secure');window.gtag('config',config.ga4Id,{send_page_view:!0,allow_google_signals:!0,allow_ad_personalization_signals:!!config.googleAdsId});if(config.googleAdsId){window.gtag('config',config.googleAdsId)}
trackEnvatoEvent(method,!0)})}
function loadGtm(){if(!config.gtmId||window.__bslGtmLoaded){return}
window.__bslGtmLoaded=!0;window.dataLayer.push({'gtm.start':new Date().getTime(),event:'gtm.js'});loadScript('../../www.googletagmanager.com/gtm5445.html?id='+encodeURIComponent(config.gtmId))}
function startThirdParty(){if(thirdPartyStarted){return}
thirdPartyStarted=!0;cleanupDelayTriggers();var iframe=isInIframe()||!!config.inIframe;initMetaPixel();if(config.googleAdsId&&!iframe){loadGoogleAds()}
if(iframe){if(config.ga4Id){loadGtag('external_iframe')}
return}
trackEnvatoEvent(config.inIframe?'server_iframe':'client',!1);if(config.gtmId){loadGtm()}else if(config.ga4Id){loadGtag('client')}}
function onInteraction(){startThirdParty()}
function cleanupDelayTriggers(){var i;for(i=0;i<INTERACTION_EVENTS.length;i++){window.removeEventListener(INTERACTION_EVENTS[i],onInteraction,{capture:!0,passive:!0})}
if(delayTimer!==null){window.clearTimeout(delayTimer);delayTimer=null}}
function scheduleThirdParty(){var i;var iframe=isInIframe()||!!config.inIframe;if(iframe||DELAY_MS<=0){startThirdParty();return}
for(i=0;i<INTERACTION_EVENTS.length;i++){window.addEventListener(INTERACTION_EVENTS[i],onInteraction,{capture:!0,passive:!0,once:!0})}
delayTimer=window.setTimeout(startThirdParty,DELAY_MS)}
window.dataLayer.push({bsl_envato_source:config.isEnvato?'envato':'',preview_source:getPreviewSource(),demo_theme:config.demoTheme,demo_host:config.demoHost,ga4_measurement_id:config.ga4Id,tracking_scope:'live_preview',in_iframe:isInIframe()});if(isEnvatoContext()){setEnvatoCookie();setPreviewSourceCookie(getPreviewSource())}
scheduleThirdParty()}(window,document,window.BSL_DEMO_TRACKING||null))
;