import { readdirSync, readFileSync } from 'node:fs';

// Lit `label`, `icon` et `order` dans l'en-tête d'une page
function readPage(url, link) {
  const header = readFileSync(url, 'utf8').match(/^---\n([\s\S]*?)\n---/)?.[1] ?? '';
  const { label, icon, order } = Object.fromEntries(
    header.split('\n').map((line) => line.split(/:\s*(.*)/, 2)),
  );
  if (!label) throw new Error(`En-tête "label" manquant : ${url.pathname}`);

  return { text: icon ? `${icon} ${label}` : label, link, order: Number(order ?? 0) };
}

const byOrder = (a, b) => b.order - a.order;

// Un groupe par dossier contenant un index.md, qui ne sert qu'à décrire le groupe (pas de page).
// L'ordre le plus élevé vient en premier.
export function sidebar(src) {
  const sections = readdirSync(src, { withFileTypes: true })
    .filter((entry) => entry.isDirectory())
    .map(({ name }) => ({ name, dir: new URL(`${name}/`, src) }))
    .map(({ name, dir }) => ({ name, dir, files: readdirSync(dir) }))
    .filter(({ files }) => files.includes('index.md'))
    .map(({ name, dir, files }) => ({
      ...readPage(new URL('index.md', dir)),
      collapsed: false,
      items: files
        .filter((file) => file.endsWith('.md') && file !== 'index.md')
        .map((file) => readPage(new URL(file, dir), `/${name}/${file.slice(0, -3)}/`))
        .sort(byOrder),
    }))
    .sort(byOrder);

  return [readPage(new URL('index.md', src), '/'), ...sections];
}
