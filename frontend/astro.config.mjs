// @ts-check
import { defineConfig } from 'astro/config';
import tailwindcss from "@tailwindcss/vite";

import node from "@astrojs/node";

// https://astro.build/config
export default defineConfig({
  site: "http://localhost:4321",
  // les pages sont créées à chaque visite : nécessaire pour lire le cookie de connexion
  output: "server",
  vite: { plugins: [tailwindcss()] },

  adapter: node({
    mode: "standalone",
  }),
});
