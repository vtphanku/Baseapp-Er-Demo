// noinspection DuplicatedCode

/**
 * Configuration file for SPA based application.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Frontend
 * @copyright Virginia Tech, All Rights Reserved.
 * @noinspection DuplicatedCode
 * @noinspection PhpDefineCanBeReplacedWithConstInspection
 */

const { defineConfig } = require('@vue/cli-service');
// Loading Node path resolver
const path = require('path');
// Loading the CI4 ENV file.
require('dotenv').config({path: path.resolve(__dirname, '../.env')});

module.exports = defineConfig({
  productionSourceMap: process.env['CI_ENVIRONMENT'] !== 'production',
  transpileDependencies: true,
  outputDir: path.resolve(__dirname, "../public/dist"),
  publicPath: process.env["app.baseURL"] + 'dist/'
});
