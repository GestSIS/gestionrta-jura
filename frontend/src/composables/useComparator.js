
const fields = [
    { designation: 'Nom', key: 'nom' },
    { designation: 'Prénom', key: 'prenom' },
    { designation: 'Date de naissance', key: 'date_naissance' },
    // { designation: 'Email', key: 'email' },
    // { designation: 'Fonction', key: 'fonction' },
    // { designation: 'NPA', key: 'npa' },
    { designation: 'Localité', key: 'localite' },
    // { designation: 'Adresse', key: 'adresse' },
];

export const compare = (previous, next) => {
    const indexedNext = Object.fromEntries(next.sapeurs.map((s) => [s.uuid, s]));
    const indexedPrevious = Object.fromEntries(
        previous.sapeurs.map((s) => [s.uuid, s]),
    );

    const startStringReplacements = {
        "rue de la ": "",
        "rue de l'": "",
        "rue du ": "",
        "rue de ": "",
        "rue ": " ",
        "ch. ": "chemin ",
        "rte ": "route ",
    }
    const stringReplacement = {
        "’": "'",
        "st-": "saint-",
        "-": "",
        " ": "",
    }

    const applyReplacements = (s) =>
        [
            ...Object.entries(stringReplacement).map(([key, replacement]) => (string) => string.replaceAll(key, replacement)),
            ...Object.entries(startStringReplacements).map(([key, replacement]) => (string) => {
                if (string.toLowerCase().startsWith(key)) {
                    return replacement + string.slice(key.length);
                }
                return string;
            }),
        ].reduce((str, fn) => fn(str), s?.toLowerCase()?.trim());


    const compareAdresse = (s1, s2) => applyReplacements(s1) !== applyReplacements(s2);
    const compare = (s1, s2) => s1?.toLowerCase()?.trim() !== s2?.toLowerCase()?.trim();
    const diffSapeur = (s1, s2) => {
        const diffBasicFields = fields.map((f) => [f.key, compare(s1[f.key], s2[f.key])]);
        diffBasicFields.push(['adresse', compareAdresse(s1.adresse, s2.adresse)]);

        const nextGroupes = new Set(s1.groupes.map((g) => g.numero));
        const previousGroupes = new Set(s2.groupes.map((g) => g.numero));
        const groupes = [...new Set([...nextGroupes, ...previousGroupes])];
        groupes.sort();
        const diffGroupes = groupes.map((g) => ({
            numero: g,
            added: nextGroupes.has(g) && !previousGroupes.has(g),
            removed: !nextGroupes.has(g) && previousGroupes.has(g),
        }));

        const nb = Math.max(s2.moyens_contact.length, s1.moyens_contact.length);
        const indexes = [0, 1, 2].filter(i => i < nb);
        s2.moyens_contact.sort();
        const previousNumbers = indexes.map((i) => s2.moyens_contact[i]?.numero ?? null);
        const nextNumbers = indexes.map((i) => s1.moyens_contact[i]?.numero ?? null);
        const diffContacts = indexes.map((i) => ({
            added: nextNumbers[i] !== null && previousNumbers[i] === null,
            updated:
                nextNumbers[i] !== null &&
                previousNumbers[i] !== null &&
                previousNumbers[i]?.replaceAll(' ', '').replace('+41', '0') !== nextNumbers[i]?.replaceAll(' ', '').replace('+41', '0'),
            removed: nextNumbers[i] === null && previousNumbers[i] !== null,
        }));

        return Object.fromEntries([
            ['updated', diffBasicFields.some(k => k[1] === true) ||
                diffContacts.some(c => c.added || c.updated || c.removed) ||
                diffGroupes.some(g => g.added || g.removed)],
            ...diffBasicFields,
            ['old_adresse', s2.adresse],
            ['groupes', diffGroupes],
            ['moyens_contact', diffContacts],
            ['previous_moyens_contact', previousNumbers],
        ]);
    };

    let added = next.sapeurs
        .filter((s) => !indexedPrevious.hasOwnProperty(s.uuid))
        .map((s) => ({ ...s, added: true, computedGroupes: s.groupes }));
    let updated = next.sapeurs
        .filter((s) => indexedNext.hasOwnProperty(s.uuid) && indexedPrevious.hasOwnProperty(s.uuid))
        .map((s) => ({
            ...s,
            computedGroupes: s.groupes,
            diff: diffSapeur(s, indexedPrevious[s.uuid]),
        }));
    let removed = previous.sapeurs
        .filter((s) => !indexedNext.hasOwnProperty(s.uuid))
        .map((s) => ({ ...s, removed: true, computedGroupes: s.groupes }));
    return [...added, ...updated, ...removed];
}