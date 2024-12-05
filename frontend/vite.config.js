import {fileURLToPath, URL} from 'node:url'
import {defineConfig, loadEnv} from 'vite'
import vue from '@vitejs/plugin-vue'
import hbs from 'rollup-plugin-hbs';
import {obfuscator} from 'rollup-obfuscator';
import autoprefixer from 'autoprefixer';

// https://vitejs.dev/config/
export default defineConfig(({mode}) => {

    const env = loadEnv(mode, fileURLToPath(new URL('../', import.meta.url)), '');

    return {
        // Shared configuration options.

        // root: "../public/dist/",
        base: env['app.baseURL'] + "/dist/",
        envDir: fileURLToPath(new URL('../', import.meta.url)),
        css: {
            postcss: {
                plugins: [
                    autoprefixer,
                ],
            },
        },

        // Build options
        build: {
            outDir: "../public/dist",
            // This property being empty is correct.
            assetsDir: "",
            emptyOutDir: true,
        },

        define: {
            // 'process.env': process.env
            'process.env.app.baseURL': JSON.stringify(env['app.baseURL']),
            'process.env.cookie.path': JSON.stringify(env['cookie.path']),
            'process.env.cookie.domain': JSON.stringify(env['cookie.domain']),
        },

        // Plugin configurations.
        plugins: [
            vue(),
            hbs({
                handlebars: {
                    // The module ID of the Handlebars runtime, exporting `Handlebars` as `default`.
                    // As a shortcut, you can pass this as the value of `handlebars` above.
                    // See the "Handlebars" section below.
                    id: 'handlebars', // Default: the path of Handlebars' CJS definition within this module

                    // Options to pass to Handlebars' `parse` and `precompile` methods.
                    options: {
                        // Whether to generate sourcemaps for the templates
                        sourceMap: true // Default: true
                    },

                    // Whether to remove newline and whitespace characters from compiled output.
                    optimize: true
                },

                // In case you want to compile files with other extensions.
                templateExtension: '.hbs', // Default: '.hbs'

                // A function that can determine whether a template is a partial.
                isPartial: (name) => name.startsWith('_') // Default: as at left
            }),
            obfuscator(),
        ],
        resolve: {
            alias: {
                '@': fileURLToPath(new URL('./src', import.meta.url))
            }
        }
    };
});
