//npm run build ./nssrc/ManageUsers/helloLoader.js -- --mode=development

const { defineConfig } = require('@vue/cli-service');
// Loading Node path resolver
const path = require('path');
// Loading the CI4 ENV file.
require('dotenv').config({path: path.resolve(__dirname, '../.env')});

module.exports = defineConfig({
  productionSourceMap: process.env['CI_ENVIRONMENT'] !== 'production',
  transpileDependencies: true,
  outputDir: path.resolve(__dirname, "../public/dist/"),
  publicPath: process.env["app.baseURL"] + 'dist/',
  filenameHashing: false,
  pages: {
    ManageUsers: './nssrc/ManageUsers.js',
    ManageUserGroups: './nssrc/ManageUserGroups.js',
  }
});
