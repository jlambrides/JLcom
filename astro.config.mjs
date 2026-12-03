import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';

export default defineConfig({
  site: 'https://johnlambrides.com',
  integrations: [sitemap({ filter: (page) => !page.includes('/thanks') })],
  // Keep CSS in files so the Content-Security-Policy can forbid inline styles.
  build: { inlineStylesheets: 'never' },
  // Never embed small files as data: URIs — the CSP only allows files from this site.
  vite: { build: { assetsInlineLimit: 0 } },
});
