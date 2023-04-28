// noinspection DuplicatedCode

/**
 * Configuration file for SPA based application.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 1.3.0_155_b4565f1_2023-04-28_15:40:20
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
