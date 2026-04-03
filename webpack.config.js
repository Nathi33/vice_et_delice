const Encore = require('@symfony/webpack-encore');

if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'dev');
}

Encore
    .setOutputPath('public/build/')
    .setPublicPath('/build')

    // Entry JS
    .addEntry('app', './assets/app.js')  // <-- point vers ton JS principal
    //.addEntry('style', './assets/style/app.css') // optionnel si tu veux un entry séparé pour le CSS

    .splitEntryChunks()
    .enableSingleRuntimeChunk()
    .cleanupOutputBeforeBuild()
    .enableSourceMaps(!Encore.isProduction())
    .enableVersioning(Encore.isProduction())
    .configureBabelPresetEnv((config) => {
        config.useBuiltIns = 'usage';
        config.corejs = '3.38';
    })

    // Copie les images automatiquement
    .copyFiles({
        from: './assets/images',         // dossier source
        to: 'images/[path][name].[hash:8].[ext]'  // destination dans public/build/images
    })
;

module.exports = Encore.getWebpackConfig();