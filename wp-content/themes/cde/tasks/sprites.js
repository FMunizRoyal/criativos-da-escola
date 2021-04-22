const gulp = require('gulp')
const util = require('gulp-util')
const spritesmith = require('gulp.spritesmith')
const livereload = require('gulp-livereload')

gulp.task('sprites', function() {

	var spriteData = gulp.src('./src/img/sprites/*.png').pipe(spritesmith({
		cssFormat: 'stylus',
		algorithm: 'binary-tree',
		padding: 2,
		imgPath: 'assets/img/sprite.png',
		imgName: 'sprite.png',
		cssName: 'sprite.scss',
		retinaImgName: 'sprite@2x.png',
		retinaSrcFilter: ['./src/img/*@2x.png'],
	}));

	spriteData.img.pipe(gulp.dest('./assets/img/'));
	spriteData.css.pipe(gulp.dest('./src/scss/utils/'));

	return spriteData;

});