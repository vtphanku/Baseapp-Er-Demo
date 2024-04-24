// noinspection DuplicatedCode

/**
 * Configuration file for SPA based application.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 1.5.2_194_522564f_2024-04-24_11:58:18
 * @package App\Frontend
 * @copyright Virginia Tech, All Rights Reserved.
 * @noinspection DuplicatedCode
 * @noinspection PhpDefineCanBeReplacedWithConstInspection
 */

const { defineConfig } = require('@vue/cli-service');
require('handlebars-loader');
// Loading Node path resolver
const path = require('path');
// Loading the CI4 ENV file.
require('dotenv').config({path: path.resolve(__dirname, '../.env')});

module.exports = defineConfig({
  productionSourceMap: process.env['CI_ENVIRONMENT'] !== 'production',
  transpileDependencies: true,
  outputDir: path.resolve(__dirname, "../public/dist"),
  publicPath: process.env["app.baseURL"] + 'dist/',
  configureWebpack : {
    module: {
      rules: [
        {test: /\.handlebars$/, loader: "handlebars-loader"}
      ]
    }
  }
});
