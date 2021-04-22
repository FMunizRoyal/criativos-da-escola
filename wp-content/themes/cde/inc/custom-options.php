<?php

function custom_panel_settings( $wp_customize ) {
 
    /**
    *
    * Redes sociais
    *
    */
    $wp_customize->add_section( 'social_networks' , array(
        'title'       => 'Redes sociais',
        'priority'    => 30,
        'description' => 'Insira os links das redes sociais que aparecerão no header do site'
    ));
    $wp_customize->add_setting( 'facebook', array('type' => 'option') );
    $wp_customize->add_control(
        'facebook', array(
            'label'     => 'Facebook',
            'section'   => 'social_networks',
            'settings'  => 'facebook'
        )
    );
    $wp_customize->add_setting( 'instagram', array('type' => 'option') );
    $wp_customize->add_control(
        'instagram', array(
            'label'     => 'Instagram',
            'section'   => 'social_networks',
            'settings'  => 'instagram'
        )
    );
    $wp_customize->add_setting( 'youtube', array('type' => 'option') );
    $wp_customize->add_control(
        'youtube', array(
            'label'     => 'Youtube',
            'section'   => 'social_networks',
            'settings'  => 'youtube'
        )
    );
    /**
    *
    * CONTATO
    *
    */
    $wp_customize->add_section( 'contact_infos' , array(
        'title'       => 'Informações de Contato',
        'priority'    => 30,
    ));
    $wp_customize->add_setting( 'address', array('type' => 'option') );
    $wp_customize->add_control(
        'address', array(
            'label'     => 'Endereço',
            'section'   => 'contact_infos',
            'settings'  => 'address'
        )
    );
    $wp_customize->add_setting( 'complement', array('type' => 'option'));
    $wp_customize->add_control(
        'complement', array(
            'label'     => 'Complemento',
            'section'   => 'contact_infos',
            'settings'  => 'complement'
        )
    );
    $wp_customize->add_setting( 'city', array('type' => 'option'));
    $wp_customize->add_control(
        'city', array(
            'label'     => 'Cidade/ Estado',
            'section'   => 'contact_infos',
            'settings'  => 'city'
        )
    );
    $wp_customize->add_setting( 'cep', array('type' => 'option'));
    $wp_customize->add_control(
        'cep', array(
            'label'     => 'CEP',
            'section'   => 'contact_infos',
            'settings'  => 'cep'
        )
    );
    $wp_customize->add_setting( 'email', array('type' => 'option') );
    $wp_customize->add_control(
        'email', array(
            'label'     => 'Email',
            'section'   => 'contact_infos',
            'settings'  => 'email'
        )
    );
    $wp_customize->add_setting( 'phone', array('type' => 'option') );
    $wp_customize->add_control(
        'phone', array(
            'label'     => 'Telefone 1',
            'section'   => 'contact_infos',
            'settings'  => 'phone'
        )
    );
    $wp_customize->add_setting( 'phone2', array('type' => 'option') );
    $wp_customize->add_control(
        'phone2', array(
            'label'     => 'Telefone 2',
            'section'   => 'contact_infos',
            'settings'  => 'phone2'
        )
    );
}
add_action( 'customize_register', 'custom_panel_settings' );
