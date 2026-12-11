// @ts-check
import { defineConfig } from 'astro/config';
import tailwindcss from "@tailwindcss/vite";

import node from "@astrojs/node";

// https://astro.build/config
export default defineConfig({
  site: "https://scientifique.fede.fpms.ac.be", // adresse du site en ligne (liens og:url)
  // les pages sont créées à chaque visite : nécessaire pour lire le cookie de connexion
  output: "server",
  vite: {
    plugins: [tailwindcss()],
    // en local : /php/... est envoyé au PHP du Docker (sur la VM c'est Nginx qui le fait)
    server: {
      proxy: {
        "/php": { target: "http://localhost:8000", rewrite: (chemin) => chemin.replace(/^\/php/, "") },
      },
    },
  },

  adapter: node({
    mode: "standalone",
  }),
});