import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';

export default defineConfig({
  site: 'https://johnlambrides.com',
  integrations: [sitemap({ filter: (page) => !page.includes('/thanks') })],
  // Keep CSS in files so the Content-Security-Policy can forbid inline styles.
  build: { inlineStylesheets: 'never' },
});
