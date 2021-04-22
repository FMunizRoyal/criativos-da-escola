const gulp = require('gulp')
const sass = require('gulp-sass')
const notify = require('gulp-notify')
const util = require('gulp-util')
const concat = require('gulp-concat')
const livereload = require('gulp-livereload')
const cleanCSS = require('gulp-clean-css')
const mmq = require('gulp-merge-media-queries')
const autoprefixer = require('gulp-autoprefixer');

gulp.task('styles_app', () => {

    return gulp
        .src('./src/scss/style.scss')
        .pipe(sass({
            outputStyle: 'compressed',
        }).on('error', sass.logError))
        .pipe(gulp.dest('./src/css/'))

});

gulp.task('styles_vendors', () => {

    var vendors = './src/vendors/**/*.css';

    return gulp
        .src(vendors)
        .pipe(concat('style_vendors.css'))
        .pipe(mmq({
            log: true
        }))
        .pipe(cleanCSS())
        .pipe(gulp.dest('./src/css'))

});

gulp.task('styles', ['styles_app', 'styles_vendors'], () => {

    var files = [
        './src/css/theme_infos.css',
        './src/css/style_vendors.css',
        './src/css/style.css'
    ];

    return gulp
        .src(files)
        .pipe(concat('style.css'))
        .pipe(autoprefixer({
            overrideBrowserslist: ['last 4 versions'],
            cascade: false
        }))
        .pipe(gulp.dest('./'))
        .pipe(global.isWatching ? notify('Styles combined!') : util.noop())
        .pipe(livereload())

});