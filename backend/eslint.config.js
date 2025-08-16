// eslint.config.js

const globals = require("globals");
const pluginJs = require("@eslint/js");

module.exports = [
  // Global ignores
  {
    ignores: ["node_modules/", "dist/"],
  },

  // Recommended ESLint rules
  pluginJs.configs.recommended,

  // Configuration for JavaScript files
  {
    files: ["**/*.js"],
    languageOptions: {
      ecmaVersion: "latest",
      sourceType: "commonjs",
      globals: {
        ...globals.node,
        ...globals.es2021,
      },
    },
    rules: {
    },
  },
];