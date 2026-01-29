import { fileURLToPath, URL} from 'node:url'
import { mergeConfig, defineConfig, configDefaults } from 'vitest/config'
import viteConfigFn from './vite.config';
import path from 'path';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

const viteConfig = typeof viteConfigFn === 'function' ? viteConfigFn({}) : viteConfigFn
export default mergeConfig(
  viteConfig,
  defineConfig({
    test: {
      environment: 'jsdom',
      exclude: [...configDefaults.exclude, 'e2e/*'],
      root: fileURLToPath(new URL('./', import.meta.url)),
      setupFiles: ['./src/tests/setup-tests.js']
    },
    resolve: {
      alias: {
        '@': path.resolve(__dirname, 'src')
      }
    }
  })
);
