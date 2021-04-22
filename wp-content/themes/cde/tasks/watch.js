const gulp = require('gulp')
const watch = require('gulp-watch')
const livereload = require('gulp-livereload')
const sequence = require('run-sequence').use(gulp)

gulp.task('watch', ['build'], function () {

	global.isWatching = true;

	livereload.listen();

	// gulp.watch('./src/img/*.png', () => {
	// 	sequence('sprites', 'styles', 'clean-css')
	// });

	gulp.watch(['./src/scss/**/*.scss', './src/vendors/**/*.css'], () => {
		sequence('styles', 'clean-css')
	});

	gulp.watch(['./src/js/**/*.js', './src/vendors/**/*.js'], () => {
		sequence('scripts', 'clean-js')
	});

});