<?php


// include __DIR__. '/inc/custom-post-types.php';
// include __DIR__. '/inc/custom-fields.php';
include __DIR__ . '/inc/custom-options.php';

function change_jquery() {
    wp_deregister_script( 'jquery' );
    wp_register_script( 'jquery', 'https://code.jquery.com/jquery-1.12.1.min.js', '1.12.1' );
  }
  add_action( 'wp_enqueue_scripts', 'change_jquery' );

# BASE CONFIGS
function theme_scripts()
{
    wp_enqueue_style('main-style', get_stylesheet_uri(), array(), '1.3', 'all');
    wp_enqueue_script('main-script', get_template_directory_uri() . '/assets/js/scripts.combined.js', array('jquery'), '1.1', false);

    wp_enqueue_script( 'waypoints' );
    wp_enqueue_style( 'animate-css' );
    wp_enqueue_style( 'vc_animate-css' );

    wp_enqueue_style('accessibility-js', 'https://cdn.igualedigital.com.br/id_a11y/assets/css/accessibility.css', array(), '1.0', 'all');
    wp_enqueue_script('accessibility-js', 'https://cdn.igualedigital.com.br/id_a11y/assets/js/polyfills.js', array('jquery'), '1.1', false);
    wp_enqueue_script('jquery-cookie-js',  'https://cdn.igualedigital.com.br/id_a11y/assets/js/jquery.cookie.js', array('jquery'), '1.1', false);
    wp_enqueue_script('acessivel-js',  'https://cdn.igualedigital.com.br/id_a11y/assets/js/acessivel.js', array('jquery'), '1.1', false);
}
add_action('wp_enqueue_scripts', 'theme_scripts');


function theme_config()
{
    add_theme_support('nav-menus');
    register_nav_menus(
        array(
            'main_menu' => 'Menu Principal',
        )
    );
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'theme_config');

function remove_menus(){
    remove_menu_page( 'index.php' ); //Dashboard 
    remove_menu_page( 'edit-comments.php' ); //Comentarios
//    remove_menu_page( 'edit.php?post_type=acf-field-group' ); //ACF
}
add_action( 'admin_menu', 'remove_menus' );


function checkSituation($id){
    $finalistas = [7, 12, 13, 14];
    $premiados = [8, 9, 10, 11];
    $mencoes = [15];

    $data = '';

    if(in_array($id, $finalistas)){
        $data = 'finalista';
    }else if(in_array($id, $premiados)){
        $data = 'premiado';
    }else if(in_array($id, $mencoes)){
        $data = 'mencao';
    }

    return $data;
}

function my_posts_where( $where ) {
	
	$where = str_replace("meta_key = 'escolas_$", "meta_key LIKE 'escolas_%", $where);
	return $where;
}

add_filter('posts_where', 'my_posts_where');

function getPostBTC()
{
    global $sitepress;
    $sitepress->switch_lang($_REQUEST['lang']);
    $page = (isset($_REQUEST['pageNumber'])) ? $_REQUEST['pageNumber'] : 0;
    $ods = $_REQUEST['ods'];
    $pais = $_REQUEST['pais'];
    $search = $_REQUEST['s'];
    header("Content-Type: text/html; charset=utf-8");
    global $posts;
    $args_posts = array();
    if(!empty($search)){
        $args_posts['s'] = $search;
    }   
    $args_posts['paged'] = $page;
    $args_posts['suppress_filters'] = false;
    $args_posts['post_type'] = 'btc';
    $args_posts['posts_per_page'] = 4;
    $args_posts['orderby'] = 'date';
    $args_posts['order'] = 'DESC';
    $args_posts['post_status'] = 'publish';
    $args_posts['tax_query'] = array();
    $args_posts['tax_query']['relation'] = 'and';

    if(!empty($ods) && $ods !== 'null'){
        $args_posts['tax_query'][1] = array();
        $args_posts['tax_query'][1]['taxonomy'] = 'ods';
        $args_posts['tax_query'][1]['field'] = 'id';
        $args_posts['tax_query'][1]['terms'] = $ods;
    }
    if(!empty($pais) && $pais !== 'null'){
        $args_posts['tax_query'][1] = array();
        $args_posts['tax_query'][1]['taxonomy'] = 'paises';
        $args_posts['tax_query'][1]['field'] = 'id';
        $args_posts['tax_query'][1]['terms'] = $pais;
    }

    // echo var_dump($args_posts);
    $posts =  new WP_Query($args_posts);
    if ($posts->have_posts()) {
        while ($posts->have_posts()) {
            $posts->the_post();
            global $post;
            include(locate_template('/inc/components/post-btc.php'));
        }
    }
    wp_reset_postdata();
    die();
}
add_action('wp_ajax_getPostBTC', 'getPostBTC');
add_action('wp_ajax_nopriv_getPostBTC', 'getPostBTC');

function getPostHistories()
{
    $page = (isset($_REQUEST['pageNumber'])) ? $_REQUEST['pageNumber'] : 0;
    $ods = $_REQUEST['ods'];
    $themes = $_REQUEST['themes'];
    $state = $_REQUEST['state'];
    $course_years = $_REQUEST['course_years'];
    $schools = $_REQUEST['schools'];
    $search = $_REQUEST['s'];
    header("Content-Type: text/html; charset=utf-8");
    global $posts;
    $args_posts = array();
    if(!empty($search)){
        $args_posts['s'] = $search;
    }   

    $args_posts['paged'] = $page;
    $args_posts['post_type'] = 'historia';
    $args_posts['posts_per_page'] = 3;
    $args_posts['order'] = 'DESC';
    $args_posts['tax_query'] = array();
    $args_posts['tax_query']['relation'] = 'and';
   
    if(!empty($themes) && $themes !== 'null'){
        $args_posts['tax_query'][1] = [];
        $args_posts['tax_query'][1]['taxonomy'] = 'histories_themes';
        $args_posts['tax_query'][1]['field'] = 'slug';
        $args_posts['tax_query'][1]['terms'] = $themes;
    }
    $args_posts['meta_query'] = array();
    $args_posts['meta_query']['relation'] = 'AND';
    if(!empty($course_years) && $course_years !== 'null'){
        $arr = explode(",", str_replace(array('[',']'), "", $course_years));
        $args_posts['meta_query'][4] = array();
        $args_posts['meta_query'][4]['relation'] = 'OR';
        $arrFormat = [];
        for($i=0; $i < count($arr); $i++){
            $val = intval($arr[$i]);
            if($val === 2 || $val === 7 || $val === 11){
                array_push($arrFormat, $arr[$i]);
            }
        }
        for($j=0; $j < count($arrFormat); $j++){
            $arr2 = array();
            $arr2['key'] = 'course_years';
            $arr2['value'] = '"'.$arrFormat[$j].'"';
            $arr2['compare'] = 'LIKE';
            array_push($args_posts['meta_query'][4], $arr2);
        }
    }

    if(!empty($ods) && $ods !== 'null'){
        $args_posts['tax_query'][1] = array();
        $args_posts['tax_query'][1]['taxonomy'] = 'ods';
        $args_posts['tax_query'][1]['field'] = 'id';
        $args_posts['tax_query'][1]['terms'] = $ods;
    }
    if(!empty($state) && $state !== 'null'){
        $args_posts['meta_query'][2] = array();
        $args_posts['meta_query'][2]['key'] = 'escolas_$_estado';
        $args_posts['meta_query'][2]['value'] = $state;
        $args_posts['meta_query'][2]['compare'] = 'LIKE';
    }
    if(!empty($schools) && $schools !== 'null'){
        $args_posts['meta_query'][3] = array();
        $args_posts['meta_query'][3]['key'] = 'escolas_$_tipo_de_escola';
        $args_posts['meta_query'][3]['value'] = $schools;
        $args_posts['meta_query'][3]['compare'] = 'LIKE';
    }


    // echo var_dump($args_posts);
    $posts =  new WP_Query($args_posts);
    if ($posts->have_posts()) {
        while ($posts->have_posts()) {
            $posts->the_post();
            global $post;
            include(locate_template('/inc/components/post-history.php'));
        }
    }
    wp_reset_postdata();
    die();
}
add_action('wp_ajax_getPostHistories', 'getPostHistories');
add_action('wp_ajax_nopriv_getPostHistories', 'getPostHistories');

function getPostIndicate()
{
    $page = (isset($_REQUEST['pageNumber'])) ? $_REQUEST['pageNumber'] : 0;
    $etapa_ensino = $_REQUEST['etapa_ensino'];
    $tipo_indicacao = $_REQUEST['tipo_indicacao'];
    $principios = $_REQUEST['principios'];
    $verbos = $_REQUEST['verbos'];
    header("Content-Type: text/html; charset=utf-8");
    global $posts;
    $args_posts = array();
    $args_posts['paged'] = $page;
    $args_posts['post_status'] = 'publish';
    $args_posts['post_type'] = 'criativos-indica';
    $args_posts['posts_per_page'] = 3;
    $args_posts['order_by'] = 'name';
    $args_posts['order'] = 'DESC';
    $args_posts['tax_query'] = array();
    $args_posts['tax_query']['relation'] = 'and';
    if(!empty($etapa_ensino) && $etapa_ensino !== 'all' && $etapa_ensino !== 'null'){
        $args_posts['tax_query'][1] = array();
        $args_posts['tax_query'][1]['taxonomy'] = 'etapa_ensino';
        $args_posts['tax_query'][1]['field'] = 'slug';
        $args_posts['tax_query'][1]['terms'] = $etapa_ensino;
    }
    if(!empty($tipo_indicacao) && $tipo_indicacao !== 'all' && $tipo_indicacao !== 'null'){
        $args_posts['tax_query'][2] = [];
        $args_posts['tax_query'][2]['taxonomy'] = 'tipo_indicacao';
        $args_posts['tax_query'][2]['field'] = 'slug';
        $args_posts['tax_query'][2]['terms'] = $tipo_indicacao;
    }
    if(!empty($principios) && $principios !== 'all' && $principios !== 'null'){
        $args_posts['tax_query'][3] = [];
        $args_posts['tax_query'][3]['taxonomy'] = 'principios';
        $args_posts['tax_query'][3]['field'] = 'slug';
        $args_posts['tax_query'][3]['terms'] = $principios;
    }
    if(!empty($verbos) && $verbos !== 'all' && $verbos !== 'null'){
        $args_posts['tax_query'][4] = [];
        $args_posts['tax_query'][4]['taxonomy'] = 'verbos';
        $args_posts['tax_query'][4]['field'] = 'slug';
        $args_posts['tax_query'][4]['terms'] = $verbos;
    }
    $posts =  new WP_Query($args_posts);
    
    if ($posts->have_posts()) {
        while ($posts->have_posts()) {
            $posts->the_post();
            global $post;
            include(locate_template('/inc/components/post-indicate.php'));
        }
    }
    wp_reset_postdata();
    die();
}
add_action('wp_ajax_getPostIndicate', 'getPostIndicate');
add_action('wp_ajax_nopriv_getPostIndicate', 'getPostIndicate');

function getPostProjects()
{
    $link = '';
    $search = $_REQUEST['s'];
    $states = $_REQUEST['states'];
    $years = $_REQUEST['years'];
    $ods = $_REQUEST['ods'];
    $themes = $_REQUEST['themes'];
    $situations = $_REQUEST['situations'];
    $course_years = $_REQUEST['current_course_years'];
    $schools = $_REQUEST['schools'];

    if(!empty($search)){
        $link .= "search=".$search."&";
    }
    if(!empty($states)){
        $link .= "states[]=".$states."&";
    }
    if(!empty($years)){
        $link .= "years[]=".$years."&";
    }
    if(!empty($ods)){
        $link .= "ods[]=".$ods."&";
    }
    if(!empty($themes)){
        $link .= "themes[]=".$themes."&";
    }
    if(!empty($situations)){
        $arr = json_decode($situations);
        for($i =0; $i < count($arr); $i++){
            $link .= "situations[]=".$arr[$i]."&";
        }
    }
    if(!empty($course_years)){
        $arr = json_decode($course_years);
        for($i =0; $i < count($arr); $i++){
            $link .= "current_course_years[]=".$arr[$i]."&";
        }
    }
    if(!empty($schools)){
        $link .= "schools[]=".$schools."&";
    }

    $url = 'https://inscricoes.criativosdaescola.com.br/api/projects/list?'.$link;
    header("Content-Type: text/html; charset=utf-8");
    $response = file_get_contents(str_replace(" ", "%20", $url));
    $response = json_decode($response);
    $posts = $response->data;

    for($i=0; $i < count($posts); $i++){
        include(locate_template('/inc/components/post-project.php'));
    }

    die();
}
add_action('wp_ajax_getPostProjects', 'getPostProjects');
add_action('wp_ajax_nopriv_getPostProjects', 'getPostProjects');


function getAllProject()
{
    $url = 'https://inscricoes.criativosdaescola.com.br/api/projects/list';
    header("Content-Type: text/html; charset=utf-8");
    $response = file_get_contents($url);
    $response = json_decode($response);
    $allPosts = $response->data;

    $posts = [];
    $rand = [];
    $aux = count($allPosts);
    while($aux > count($rand)){
        $randInt = random_int(0, $aux - 1);
        if(!in_array($randInt, $rand)){
            array_push($rand, $randInt);
            array_push($posts, $allPosts[$randInt]);
        }
    }
    for($i=0; $i < count($posts); $i++){
        include(locate_template('/inc/components/post-project.php'));
    }

    die();
}
add_action('wp_ajax_getAllProject', 'getAllProject');
add_action('wp_ajax_nopriv_getAllProject', 'getAllProject');

function loadMoreProjects()
{   
    $link = '';
    $page = $_GET['page'];
    $search = $_REQUEST['s'];
    $states = $_REQUEST['states'];
    $years = $_REQUEST['years'];
    $ods = $_REQUEST['ods'];
    $themes = $_REQUEST['themes'];
    $situations = $_REQUEST['situations'];
    $course_years = $_REQUEST['current_course_years'];
    $schools = $_REQUEST['schools'];

    if(!empty($search)){
        $link .= "search=".$search."&";
    }
    if(!empty($states)){
        $link .= "states[]=".$states."&";
    }
    if(!empty($years)){
        $link .= "years[]=".$years."&";
    }
    if(!empty($ods)){
        $link .= "ods[]=".$ods."&";
    }
    if(!empty($themes)){
        $link .= "themes[]=".$themes."&";
    }
    if(!empty($situations)){
        $arr = json_decode($situations);
        for($i =0; $i < count($arr); $i++){
            $link .= "situations[]=".$arr[$i]."&";
        }
    }
    if(!empty($course_years)){
        $arr = json_decode($course_years);
        for($i =0; $i < count($arr); $i++){
            $link .= "current_course_years[]=".$arr[$i]."&";
        }
    }
    if(!empty($schools)){
        $link .= "schools[]=".$schools."&";
    }
    $link .= "page=".$page;

    $url = 'https://inscricoes.criativosdaescola.com.br/api/projects/list?'.$link;
    header("Content-Type: text/html; charset=utf-8");
    $response = file_get_contents($url);
    $response = json_decode($response);
    $allPosts = $response->data;

    $posts = [];
    $rand = [];
    $aux = count($allPosts);
    while($aux > count($rand)){
        $randInt = random_int(0, $aux - 1);
        if(!in_array($randInt, $rand)){
            array_push($rand, $randInt);
            array_push($posts, $allPosts[$randInt]);
        }
    }
    for($i=0; $i < count($posts); $i++){
        include(locate_template('/inc/components/post-project.php'));
    }

    die();
}
add_action('wp_ajax_loadMoreProjects', 'loadMoreProjects');
add_action('wp_ajax_nopriv_loadMoreProjects', 'loadMoreProjects');

function getIDS($posts){
    $ids = [];
    
    foreach($posts as $post){
        setup_postdata($post);
        array_push($ids, get_the_ID());
    }
    return $ids;
}

function youtubeEmbed($url){
    preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
    // echo var_dump($match[1]);
    return "https://www.youtube.com/embed/".$match[1]."?rel=0";
}


function getAwardPost()
{
    $id = $_REQUEST['year'];
    $args = array(
    'post_type' => 'premiado',
    'posts_per_page' => 1, 
    'include' => $id,
    );
    $posts = get_posts($args);
    
    foreach($posts as $post):
        setup_postdata($post);
        include(locate_template('/inc/components/premiado.php'));
    
    endforeach;
    wp_reset_postdata();
    die();
}
add_action('wp_ajax_getAwardPost', 'getAwardPost');
add_action('wp_ajax_nopriv_getAwardPost', 'getAwardPost');

function getLastEditionPost()
{
    $id = $_REQUEST['id'];
    $args = array(
        'post_type' => 'edicoes-anteriores',
        'posts_per_page' => 1,   
        'include' => $id,
    );
    $posts = get_posts($args);
    
    foreach($posts as $post):
        setup_postdata($post);
        include(locate_template('/inc/parts/lastEdition-content.php'));
    
    endforeach;
    wp_reset_postdata();
    die();
}
add_action('wp_ajax_getLastEditionPost', 'getLastEditionPost');
add_action('wp_ajax_nopriv_getLastEditionPost', 'getLastEditionPost');

function more_post_ajax(){
    $page = (isset($_REQUEST['pageNumber'])) ? $_REQUEST['pageNumber'] : 0;
    header("Content-Type: text/html");
	global $posts;
    $args_posts = array(
        'post_type' => 'post',
        'order' => 'DESC',
        'posts_per_page' => 3,
		'paged'    => $page,
	);	
	$posts = get_posts($args_posts);
    foreach($posts as $post): setup_postdata( $post );
        include(locate_template('/inc/components/post-news.php'));
	endforeach;
    wp_reset_postdata();
}

add_action('wp_ajax_more_post_ajax', 'more_post_ajax');
add_action('wp_ajax_nopriv_more_post_ajax', 'more_post_ajax');


function wd_hierarchical_tags_register() {
    
    global $wp_rewrite;

    $labels = array(
        'name'                       => 'Tags',
        'singular_name'              => 'Tag',
        'menu_name'                  => 'Tags',
        'all_items'                  => 'Ver todas',
        'new_item_name'              => 'Nova Tag',
        'add_new_item'               => 'Nova Tag',
        'edit_item'                  => 'Editar Tag',
      );
    register_taxonomy( 'post_tag', 'post', array(
    'hierarchical'              => false, 
    'query_var'                 => 'tag',
    'labels'                    => $labels,
    'public'                    => true,
    'show_ui'                   => true,
    'show_admin_column'         => true,
    '_builtin'                  => true,
  ) );

}
add_action('init', 'wd_hierarchical_tags_register');

function excerpt($limit) {
    $excerpt = explode(' ', get_the_excerpt(), $limit);
    if (count($excerpt)>=$limit) {
      array_pop($excerpt);
      $excerpt = implode(" ",$excerpt).'...';
    } else {
      $excerpt = implode(" ",$excerpt);
    }
    $excerpt = preg_replace('`\[[^\]]*\]`','',$excerpt);
    return $excerpt;
  }

add_action('admin_head', 'customAdmin');

function customAdmin() {
  echo '<style>
    .editor-styles-wrapper .comment__svgs{
		display: none;
	}
    .editor-styles-wrapper .comment__list{
        font-weight: 700;
        font-size: 20px;
        padding: 0 40px;
	}
  </style>';
}

function getLang($lang){
    if(ICL_LANGUAGE_CODE === 'pt-br'){
        if($lang === 'pt-br'){
            return 'Português';
        }else if($lang === 'en'){
            return 'Inglês';
        }else if($lang === 'es'){
            return 'Espanhol';
        }
    }else if(ICL_LANGUAGE_CODE === 'en'){
        if($lang === 'pt-br'){
            return 'Portuguese';
        }else if($lang === 'en'){
            return 'English';
        }else if($lang === 'es'){
            return 'Spanish';
        }
    }else if(ICL_LANGUAGE_CODE === 'es'){
        if($lang === 'pt-br'){
            return 'Portugués';
        }else if($lang === 'en'){
            return 'Inglés';
        }else if($lang === 'es'){
            return 'Español';
        }
    }
}

function hide_siteadmin() {
  
	if (current_user_can('contributor')) {

   		remove_menu_page( 'edit.php' );
		remove_menu_page( 'opinionstage-getting-started' );
		remove_menu_page( 'edit.php?post_type=elementor_library' );
		remove_menu_page( 'wpcf7' );
		remove_menu_page( 'tools.php' );
		remove_menu_page( 'qsm_dashboard' );
		remove_menu_page( 'customtaxorder' );
		remove_menu_page( 'edit.php?post_type=projetos-pelo-mundo' );
		remove_menu_page( 'edit.php?post_type=edicoes_anteriores' );
		remove_menu_page( 'edit.php?post_type=criativos_indica' );
		remove_menu_page( 'edit.php?post_type=awarded' );
		remove_menu_page( 'edit.php?post_type=historia' );

	}
}
add_action('admin_head', 'hide_siteadmin');

function remove_admin_bar_items($wp_admin_bar) {
    if (current_user_can('contributor')) {

        $wp_admin_bar->remove_node('comments');
        $wp_admin_bar->remove_node('new-content');

    }
}
add_action('admin_bar_menu', 'remove_admin_bar_items', 999);

// This setting is saved to the database, so it might be better to run this on theme/plugin activation
function add_theme_caps() {
    // gets the author role
    $role = get_role( 'contributor' );
 
    // This only works, because it accesses the class instance.
    // would allow the author to edit others' posts for current theme only
    $role->add_cap( 'manage_categories' );
    $role->add_cap( 'upload_files' );
	$role->add_cap( 'publish_posts' );
	$role->add_cap( 'read_private_pages' );
}
//add_action( 'admin_init', 'add_theme_caps');