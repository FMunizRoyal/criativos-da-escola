const gulp = require('gulp')
const clean = require('gulp-clean')
const projectFolder = '.'

gulp.task('clean', function() {
  var files = [
      './assets/js/app.js',
      './assets/js/app_vendors.js',
      './style_vendors.css'
  ];
  return gulp
          .src(files, {read: false})
          .pipe(clean());
});

gulp.task('clean-css', function() {
  return gulp
          .src('./style_vendors.css', {read: false})
          .pipe(clean());
});

gulp.task('clean-js', function() {
  var files = [
      './assets/js/app.js',
      './assets/js/app_vendors.js'
  ];
  return gulp
          .src(files, {read: false})
          .pipe(clean());
});