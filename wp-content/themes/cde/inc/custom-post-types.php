<?php 

register_taxonomy( 'post_tag', 'post', array(
  'hierarchical'              => true, 
  'query_var'                 => 'tag',
  'labels'                    => $labels,
  'rewrite'                   => $rewrite,
  'public'                    => true,
  'show_ui'                   => true,
  'show_admin_column'         => true,
  '_builtin'                  => true,
) );