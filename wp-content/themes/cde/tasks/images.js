const gulp = require('gulp')
const imagemin = require('gulp-imagemin')

gulp.task('imagens_min', () => {

	return gulp
         .src('./assets/img/**/*')
        .pipe(imagemin())
        .pipe(gulp.dest('./assets/img'))
});