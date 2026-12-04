<?php
/** Offline tests of real theme handlers. WordPress persistence/mail are simulated; no network or database. */
if ( PHP_SAPI !== 'cli' ) { http_response_code(404); exit; }
define( 'ABSPATH', __DIR__ );
define( 'MINUTE_IN_SECONDS', 60 );
$state = array(); $route = ''; $origin = 'http://holtholdings.us'; $secure = false; $admin = false; $cache_calls = 0;
class TestRedirect extends Exception { public $url; public function __construct( $url ) { $this->url = $url; } }
class WP_Error {}
function add_action(...$args) {} function add_filter(...$args) {} function remove_action(...$args) {}
function wp_dequeue_style($handle) { global $state; $state['dequeued'][]=$handle; }
function get_template_directory() { return dirname(__DIR__,2); }
function home_url($path='/') { global $origin; return $origin.$path; }
function is_ssl() { global $secure; return $secure; } function is_admin() { global $admin; return $admin; }
function is_front_page() { global $route; return !$route; } function is_page($slug=null) { global $route; return $slug===null ? (bool)$route : $route===$slug; }
function is_404() { global $missing; return !empty($missing); }
function get_post_field(...$args) { global $route; return $route; } function get_queried_object_id() { return 1; }
function nocache_headers() { global $cache_calls; $cache_calls++; }
function wp_safe_redirect($url,...$args) { throw new TestRedirect($url); }
function wp_parse_url($url,$part=-1) { return parse_url($url,$part); }
function get_theme_mod($key,$default='') { global $state; return $state['theme_mods'][$key] ?? $default; }
function wp_unslash($value) { return $value; }
function sanitize_text_field($s) { return trim(strip_tags($s)); }
function sanitize_textarea_field($s) { return trim(strip_tags($s)); }
function sanitize_email($s) { return filter_var($s,FILTER_SANITIZE_EMAIL); }
function is_email($s) { return filter_var($s,FILTER_VALIDATE_EMAIL); }
function sanitize_key($s) { return preg_replace('/[^a-z0-9_-]/','',strtolower($s)); }
function absint($s) { return abs((int)$s); }
function __($s,...$args) { return $s; }
function esc_html($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function esc_attr($s) { return esc_html($s); }
function esc_url($s) { return esc_html($s); }
function wp_verify_nonce($nonce,$action) { return $nonce==='test-valid' && $action==='holt_merch_inquiry'; }
function wp_list_pluck($items,$key) { return array_column($items,$key); }
function wp_salt(...$args) { return 'local-fixture-not-a-credential'; }
function get_transient($key) { global $state; return $state['transients'][$key]??false; }
function set_transient($key,$value,$ttl) { global $state; $state['transients'][$key]=$value; }
function get_post_type($id) { global $state; return $state['posts'][$id]['post_type']??''; }
function wp_insert_post($post,...$args) { global $state; if(!empty($state['storage_failure']))return new WP_Error(); $id=count($state['posts']??array())+1; $state['posts'][$id]=$post; return $id; }
function is_wp_error($value) { return $value instanceof WP_Error; }
function update_post_meta($id,$key,$value) { global $state; $state['meta'][$id][$key]=$value; }
function wp_mail(...$args) { global $state; $state['mail'][]=$args; return empty($state['mail_failure']); }
function current_time(...$args) { return '2026-11-30 00:00:00'; }
function add_query_arg($args,$value=null,$url=null) { if(!is_array($args))$args=array($args=>$value);else $url=$value; $parts=explode('#',$url,2);return $parts[0].'?'.http_build_query($args).(isset($parts[1])?'#'.$parts[1]:''); }
require get_template_directory().'/functions.php';
function check($value,$message) { if(!$value)throw new Exception($message); }
function redirected($callback) { try{$callback();}catch(TestRedirect $r){return $r->url;}return ''; }

check(holt_holdings_link_rel('https://lowvoltvault.com/library?utm_content=home_feature_library')==='noopener','Product referral keeps opener isolation without suppressing origin');
foreach(array('http://lowvoltvault.com/', 'https://lowvoltvault.com.example.org/', 'https://example.org/') as $destination){check(holt_holdings_link_rel($destination)==='noopener noreferrer','Other destinations retain no-referrer protection');}
check(holt_holdings_link_rel('https://www.amazon.com/')==='sponsored noopener noreferrer','Affiliate safeguards retained');
check(holt_holdings_link_rel('/about/')==='','Relative links unchanged');
check(holt_holdings_link_rel(home_url('/about/'))==='noopener noreferrer','Existing absolute-link handling unchanged');

$route='ordinary-content-page';holt_holdings_template_styles();check(empty($state['dequeued']),'Editor styles retained on content pages');
$route='about';holt_holdings_template_styles();check(count($state['dequeued'])===4,'Unused block styles removed only from managed templates');
$missing=true;
ob_start();holt_holdings_canonical_url();$canonical=ob_get_clean();check($canonical==='','Missing pages do not advertise a canonical');
check(holt_holdings_form_result_robots(array('index'=>true))===array('noindex'=>true),'Missing pages are noindex');
check(strpos(holt_holdings_vault_url('','recovery'),'utm_content=not-found_recovery')!==false,'Missing-page attribution does not include arbitrary request paths');
$missing=false;
check(holt_holdings_metadata_url('http://holtholdings.us/about/')==='https://holtholdings.us/about/','Production metadata is HTTPS');
check(holt_holdings_metadata_url('http://localhost/about/')==='http://localhost/about/','Preview metadata unchanged');

$_SERVER=array('REQUEST_METHOD'=>'GET','HTTP_HOST'=>'holtholdings.us','REQUEST_URI'=>'/about/?source=test');
check(redirected('holt_holdings_public_https')==='https://holtholdings.us/about/?source=test','HTTP upgrade preserves path and query');
$secure=true;check(redirected('holt_holdings_public_https')==='','HTTPS never loops');$secure=false;
foreach(array('POST','OPTIONS') as $method){$_SERVER['REQUEST_METHOD']=$method;check(redirected('holt_holdings_public_https')==='','Non-page methods untouched');}
$_SERVER['REQUEST_METHOD']='GET';$admin=true;check(redirected('holt_holdings_public_https')==='','Admin untouched');$admin=false;
$_SERVER['HTTP_HOST']='staging.example.test';check(redirected('holt_holdings_public_https')==='','Staging untouched');$_SERVER['HTTP_HOST']='holtholdings.us';
foreach(array('//other.test/path',"/\r\nLocation: x",'/\\other.test') as $uri){$_SERVER['REQUEST_URI']=$uri;check(redirected('holt_holdings_public_https')==='','Unsafe URI rejected');}
$cache_calls=0;foreach(array('','about','contact','digital-products') as $route){holt_holdings_form_cache_policy();}check($cache_calls===0,'Ordinary pages remain cacheable');
$route='merch';holt_holdings_form_cache_policy();check($cache_calls===1 && DONOTCACHEPAGE,'Only merchandise bypasses cache');
$_GET=array('merch_status'=>'error');check(holt_holdings_form_result_robots(array())['noindex']===true,'Result URLs noindex');$route='about';check(holt_holdings_form_result_robots(array())===array(),'Normal pages remain indexable');

$origin='https://holtholdings.us';$_SERVER['REQUEST_METHOD']='POST';$_SERVER['REMOTE_ADDR']='192.0.2.1';
$valid=array('holt_merch_nonce'=>'test-valid','name'=>'Local Test','email'=>'test@example.invalid','product'=>holt_holdings_home_config()['merchandise'][0]['name'],'quantity'=>'1','website'=>'');
function submit($input) { $_POST=$input; return redirected('holt_holdings_handle_merch_inquiry'); }
foreach(array(array('quantity'=>'-1'),array('quantity'=>'1.5'),array('quantity'=>'26'),array('email'=>"test@example.invalid\r\nBcc: x"),array('name'=>array('bad')),array('product'=>'unknown')) as $invalid){$state=array();check(strpos(submit(array_merge($valid,$invalid)),'merch_status=error')!==false,'Invalid input rejected');check(empty($state['posts'])&&empty($state['mail']),'Invalid input has no side effects');}
$state=array();check(strpos(submit(array_merge($valid,array('holt_merch_nonce'=>'old'))),'merch_status=expired')!==false,'Expired nonce distinguished');
$state=array();submit(array_merge($valid,array('website'=>'bot')));check(empty($state['posts'])&&empty($state['mail']),'Honeypot rejected without mail');
$state=array('storage_failure'=>true);check(strpos(submit($valid),'storage_failed')!==false && empty($state['mail']),'Storage failure never sends mail');
$state=array('mail_failure'=>true);check(strpos(submit($valid),'stored_email_failed')!==false,'Mail failure is honest');check($state['posts'][1]['post_status']==='private' && $state['meta'][1]['_email_status']==='failed','Request survives mail failure privately');
check(strpos(submit($valid),'duplicate')!==false && count($state['mail'])===1 && count($state['posts'])===1,'Duplicate does not write or notify twice');
$state=array();check(strpos(submit($valid),'stored_email_accepted')!==false,'Success path');check($state['mail'][0][3]===array('Reply-To: test@example.invalid'),'Reply-To uses validated email only');
submit(array_merge($valid,array('notes'=>'second')));submit(array_merge($valid,array('notes'=>'third')));check(strpos(submit(array_merge($valid,array('notes'=>'fourth'))),'rate_limited')!==false && count($state['posts'])===3,'Rate limit protects storage and mail');
echo "PASS: HTTPS scope/loop guards; isolated form caching; result robots; validation, nonce, honeypot, private storage, duplicate/rate limits and mail failure paths (offline WordPress doubles).\n";

// Adding a managed route creates only the missing page, preserving existing content.
define('DAY_IN_SECONDS', 86400); define('OBJECT', 'OBJECT');
function get_page_by_path($slug,...$args) { global $state; return $state['existing_pages'][$slug] ?? null; }
$state=array('existing_pages'=>array());
foreach(holt_holdings_site_pages() as $slug=>$page) if($slug!=='links') $state['existing_pages'][$slug]=(object)array('post_status'=>'draft','post_content'=>'Existing content');
holt_holdings_ensure_site_pages();
check(count($state['posts'])===1 && $state['posts'][1]['post_name']==='links','Only missing links page created');
holt_holdings_ensure_site_pages();check(count($state['posts'])===1,'Page bootstrap is bounded by transient');
$state=array('existing_pages'=>array_fill_keys(array_keys(holt_holdings_site_pages()),(object)array('post_status'=>'draft')));
holt_holdings_ensure_site_pages();check(empty($state['posts']),'Existing pages, including draft links page, never overwritten');
echo "PASS: new links route bootstrap preserves existing pages and content.\n";

// Central directory integrity and the retained storefront override.
$state=array();$ids=array();$urls=array();
foreach(holt_holdings_amazon_directory() as $group) foreach($group['items'] as $id=>$item) {
 check(!in_array($id,$ids,true),'Placement keys unique across groups');$ids[]=$id;
 check(!in_array($item['url'],$urls,true),'No duplicate affiliate destination');$urls[]=$item['url'];
}
check(count($ids)===count(json_decode(file_get_contents(__DIR__.'/amazon-links.expected.json'),true))+1,'Approved supplied links plus storefront');
check(!in_array('jewelry-making',$ids,true),'Owner-removed category remains absent');
$state=array('theme_mods'=>array('amazon_storefront_url'=>'https://www.amazon.com/shop/austindholt?ref=existing_setting','amazon_prime_url'=>'https://example.invalid/legacy'));
$config=holt_holdings_home_config();
check(count($config['resources'])===1,'Curated resources no longer carry unused service duplicates');
check($config['resources'][0]['url']===holt_holdings_amazon_url('storefront'),'Resources and hub share storefront override');
check(holt_holdings_amazon_url('prime')==='https://amzn.to/'.json_decode(file_get_contents(__DIR__.'/amazon-links.expected.json'),true)['prime'],'Legacy saved Prime setting cannot replace supplied URL');
check(isset($state['theme_mods']['amazon_prime_url']),'Saved legacy setting remains intact');
class TestCustomizer { public $controls=array(); function add_section(...$args) {} function add_setting(...$args) {} function add_control($id,$options) { $this->controls[$id]=$options; } }
$customizer=new TestCustomizer();holt_holdings_customize_register($customizer);
foreach(array('amazon_prime_url','audible_url','amazon_business_url') as $id) check(!isset($customizer->controls[$id]),'No misleading inactive service control');
check(isset($customizer->controls['amazon_storefront_url']),'Working storefront control retained');
echo "PASS: centralized directory, unique placements/destinations, storefront override and legacy-setting preservation.\n";

$route='links'; $missing=false;
ob_start(); holt_holdings_fallback_menu(); $menu=ob_get_clean();
check(substr_count($menu,'class="menu-group"')===3,'Three navigation groups');
check(substr_count($menu,'<a ')===8,'All eight destinations are discoverable');
foreach(array_keys(holt_holdings_site_pages()) as $slug) check(strpos($menu,'/'.$slug.'/')!==false,'Managed page in primary navigation: '.$slug);
check(strpos($menu,'utm_content=links_navigation')!==false,'Direct LVV navigation retains placement');
check(strpos($menu,'external website')!==false,'External destination has accessible identification');
check(strpos($menu,'aria-current="page">Austin’s Links')!==false,'Current Links page uses approved label');
check(holt_holdings_site_pages()['links']['title']==='Austin’s Links','Sharing/document title uses approved label');
echo "PASS: grouped navigation, current-page label and direct product placement.\n";
