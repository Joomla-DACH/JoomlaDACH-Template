const { pipeline } = require('stream');
const gulp = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const cleanCSS = require('gulp-clean-css');
const babel = require('gulp-babel');
const concat = require('gulp-concat');
const strip = require('gulp-strip-comments');

// Alle Tasks nutzen pipeline statt .pipe(): Nur so kommt z.B. ein Sass-Fehler bei gulp an,
// wird ausgegeben und bricht den Build ab (bei watch wird er nur geloggt).
gulp.task('parse-template-scss', function(done) {
    pipeline(
        gulp.src('src/templates/joomladach2023/assets/scss/template.scss'),
        sass(),
        cleanCSS(),
        gulp.dest('src/templates/joomladach2023/assets/css'),
        done
    );
});

gulp.task('parse-critical-scss', function(done) {
    pipeline(
        gulp.src('src/templates/joomladach2023/assets/scss/critical.scss'),
        sass(),
        cleanCSS(),
        gulp.dest('src/templates/joomladach2023/assets/css'),
        done
    );
});

gulp.task('parse-script', function(done) {
    pipeline(
        gulp.src('src/templates/joomladach2023/assets/js/template.js', {sourcemaps: true}),
        babel({
            presets: ['@babel/env']
        }),
        strip(),
        concat('template.min.js'),
        gulp.dest('src/templates/joomladach2023/assets/js', {sourcemaps: '.'}),
        done
    );
});

gulp.task('watch', function() {
    gulp.watch('src/templates/joomladach2023/assets/scss/**/*.scss', gulp.series('parse-template-scss'));
    gulp.watch('src/templates/joomladach2023/assets/scss/**/*.scss', gulp.series('parse-critical-scss'));
    gulp.watch('src/templates/joomladach2023/assets/js/template.js', gulp.series('parse-script'));
});

gulp.task('default', gulp.series('parse-template-scss', 'parse-critical-scss', 'parse-script'));