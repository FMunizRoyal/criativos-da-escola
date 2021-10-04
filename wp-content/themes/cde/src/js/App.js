// var animations = require('./animations');
var menu = require('./menu');
var modal = require('./modal');
// var fancybox = require('./fancybox');
// var publication = require('./publication');
var header = require('./header');
var events = require('./events');
var home = require('./home');
var criativos = require('./criativos');
var dfc = require('./dfc');
var noticias = require('./noticias');
var single = require('./single');
var faq = require('./faq');
var desafio = require('./desafio');
var edicoesAnteriores = require('./edicoesAnteriores');
var historias = require('./historias');
var singleProject = require('./singleProject');
var comment = require('./comment');
var educationalSupport = require('./educationalSupport');
var courses = require('./courses');
var filter = require('./filter');
var search = require('./search');
var awarded = require('./awarded');
var api = require('./api');
var contact = require('./contact');
var btc = require('./btc');
var cookie = require('./cookie');

jQuery(document).ready(($) => {
    const $window = $(window)

    home.init($);
    api.init($);
    api.project($);
    cookie.init($);
    events.init($);
    events.validations($);

    // animations.init($);
    menu.init($);
    if ($window.width() <= 768) {
        menu.search($);
    }
    modal.init($);
    // fancybox.init($);
    faq.dropdown($);
    filter.init($);
    historias.init($);
    contact.init($);
    educationalSupport.init($);
    awarded.init($);
    btc.init($);
    btc.like($);

    home.carousel($);
    criativos.carousel($);
    dfc.carousel($);
    noticias.carousel($);
    single.carousel($);
    faq.init($);
    desafio.carousel($);
    edicoesAnteriores.init($);
    historias.carousel($);
    singleProject.carousel($);
    comment.carousel($);
    educationalSupport.carousel($);
    btc.carousel($);
    // educationalSupport.filter($);
    courses.carousel($);
    search.carousel($);
    edicoesAnteriores.carousel($);
    awarded.api($);

    $window.on('scroll', () => {
        // animations.init($);
        header.scroll($);
    });

});



