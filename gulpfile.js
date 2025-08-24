const gulp = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const sourcemaps = require('gulp-sourcemaps');
const autoprefixer = require('gulp-autoprefixer');
const cleanCSS = require('gulp-clean-css');
const terser = require('gulp-terser');
const concat = require('gulp-concat');
const browserSync = require('browser-sync').create();

// --- PATHS ---
const paths = {
    scss: {
        src: 'scss/main.scss', // Changed to a single entry point
        dest: 'public/assets/css/'
    },
    js: {
        src: 'js/**/*.js',
        dest: 'public/assets/js/'
    },
    php: {
        src: '**/*.php'
    }
};

// --- TASKS ---

// Compile SCSS, autoprefix, minify, and create sourcemaps
function styles() {
    return gulp.src(paths.scss.src)
        .pipe(sourcemaps.init())
        .pipe(sass().on('error', sass.logError))
        .pipe(autoprefixer())
        .pipe(cleanCSS())
        .pipe(concat('style.min.css'))
        .pipe(sourcemaps.write('.'))
        .pipe(gulp.dest(paths.scss.dest))
        .pipe(browserSync.stream());
}

// Concatenate and minify JS files
function scripts() {
    return gulp.src(paths.js.src)
        .pipe(sourcemaps.init())
        .pipe(concat('app.min.js'))
        .pipe(terser())
        .pipe(sourcemaps.write('.'))
        .pipe(gulp.dest(paths.js.dest))
        .pipe(browserSync.stream());
}

// BrowserSync server for live reloading
// IMPORTANT: You need a local PHP server running for this to work.
// Example: `php -S localhost:8000 -t public`
function serve() {
    browserSync.init({
        proxy: 'localhost:8000', // Proxy your local PHP server
        notify: false
    });

    gulp.watch(paths.scss.src, styles);
    gulp.watch(paths.js.src, scripts);
    gulp.watch(paths.php.src).on('change', browserSync.reload);
}

// --- EXPORTS ---
exports.styles = styles;
exports.scripts = scripts;
exports.serve = serve;

// Default task: `gulp`
const build = gulp.parallel(styles, scripts);
gulp.task('build', build);
gulp.task('default', gulp.series(build, serve));
