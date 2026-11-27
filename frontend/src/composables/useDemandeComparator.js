import { formatPhoneNumber, sortMoyensContact } from './usePhoneFormatter';

const fields = [
    { designation: 'Nom', key: 'nom' },
    { designation: 'Prénom', key: 'prenom' },
    { designation: 'Date de naissance', key: 'date_naissance' },
    // { designation: 'Email', key: 'email' },
    // { designation: 'Fonction', key: 'fonction' },
    // { designation: 'NPA', key: 'npa' },
    // { designation: 'Localité', key: 'localite' },
    // { designation: 'Adresse', key: 'adresse' },
];

/**
 * Compare deux demandes sapeur par sapeur.
 *
 * advancedComparison (true par défaut) : ignore les différences de mise en forme des
 * adresses (type de voie, articles, tirets, espaces, St-/Saint-) et les exceptions de
 * localité/adresse. À false, seule la normalisation de base (casse, espaces de début/fin,
 * accents, apostrophes) est appliquée : toute autre modification est affichée, et la
 * fonction est également comparée.
 */
export const compare = (previous, next, { advancedComparison = true } = {}) => {
    const indexedNext = Object.fromEntries(next.sapeurs.map((s) => [s.uuid, s]));
    const indexedPrevious = Object.fromEntries(previous.sapeurs.map((s) => [s.uuid, s]));

    const startStringReplacements = {
        'rue ': '',
        'ch. ': 'chemin ',
        'chemin ': '',
        'rte ': 'route ',
        'route ': '',
        'des ': '',
        'de ': '',
        'du ': '',
        'les ': '',
        'le ': '',
        'la ': '',
        "l'": '',
    };
    const stringReplacement = {
        'st-': 'saint-',
        '-': '',
        ' ': '',
    };
    const localiteException = ['france', 'roches be', 'malleray'];
    const adresseExceptions = ['berne', 'france'];

    const normalize = (s) =>
        s
            ?.toLowerCase()
            ?.trim()
            ?.normalize('NFD')
            ?.replace(/\p{Diacritic}/gu, '')
            ?.replaceAll('’', "'");

    const applyReplacements = (s) =>
        [
            ...Object.entries(startStringReplacements).map(([key, replacement]) => (string) => {
                if (string.toLowerCase().startsWith(key)) {
                    return replacement + string.slice(key.length);
                }
                return string;
            }),
            ...Object.entries(stringReplacement).map(
                ([key, replacement]) =>
                    (string) =>
                        string.replaceAll(key, replacement),
            ),
        ].reduce((str, fn) => fn(str), normalize(s));

    const compareString = (s1, s2) => normalize(s1) !== normalize(s2);
    const compareLocalite = (s1, s2) => {
        if (!advancedComparison) {
            return compareString(s1, s2);
        }
        if (localiteException.includes(normalize(s1)) || localiteException.includes(normalize(s2))) {
            return false;
        }
        return compareString(s1, s2);
    };
    const compareAdresse = (s1, s2) => {
        if (!advancedComparison) {
            return compareString(s1, s2);
        }
        if (adresseExceptions.includes(normalize(s1)) || adresseExceptions.includes(normalize(s2))) {
            return false;
        }
        return applyReplacements(s1) !== applyReplacements(s2);
    };
    const diffSapeur = (s1, s2) => {
        const diffBasicFields = fields.map((f) => [f.key, compareString(s1[f.key], s2[f.key])]);
        diffBasicFields.push(['localite', compareLocalite(s1.localite, s2.localite)]);
        diffBasicFields.push(['adresse', compareAdresse(s1.adresse, s2.adresse)]);
        if (!advancedComparison) {
            diffBasicFields.push(['fonction', compareString(s1.fonction, s2.fonction)]);
        }

        // Groupes
        const nextGroupes = new Set(s1.groupes.map((g) => g.numero.toLowerCase()));
        const previousGroupes = new Set(s2.groupes.map((g) => g.numero.toLowerCase()));
        const groupes = [...new Set([...nextGroupes, ...previousGroupes])];
        groupes.sort();
        const diffGroupes = groupes.map((g) => ({
            numero: g,
            added: nextGroupes.has(g) && !previousGroupes.has(g),
            removed: !nextGroupes.has(g) && previousGroupes.has(g),
        }));

        // Moyens de contact
        const previousNumbers = new Set(s2.moyens_contact.map((m) => formatPhoneNumber(m.numero)));
        const nextNumbers = new Set(s1.moyens_contact.map((m) => formatPhoneNumber(m.numero)));
        const removed = [...previousNumbers].filter((n) => !nextNumbers.has(n));
        const added = [...nextNumbers].filter((n) => !previousNumbers.has(n));

        const diffMoyensContact = sortMoyensContact([
            ...s1.moyens_contact.map((m) => ({
                ...m,
                added: added.includes(formatPhoneNumber(m.numero)),
                removed: false,
            })),
            ...s2.moyens_contact
                .filter((m) => removed.includes(formatPhoneNumber(m.numero)))
                .map((m) => ({ ...m, removed: true, added: false })),
        ]);

        return Object.fromEntries([
            [
                'updated',
                diffBasicFields.some((k) => k[1] === true) ||
                diffMoyensContact.some((c) => c.added || c.removed) ||
                diffGroupes.some((g) => g.added || g.removed),
            ],
            ...diffBasicFields,
            ['old_adresse', s2.adresse],
            ['old_nom', s2.nom],
            ['old_prenom', s2.prenom],
            ['old_fonction', s2.fonction],
            ['groupes', diffGroupes],
            ['moyens_contact', diffMoyensContact],
        ]);
    };

    let added = next.sapeurs
        .filter((s) => !indexedPrevious.hasOwnProperty(s.uuid))
        .map((s) => ({ ...s, added: true, computedGroupes: s.groupes, moyens_contact: sortMoyensContact(s.moyens_contact) }))
        .filter((s) => s.hors_effectif === false);
    let updated = next.sapeurs
        .filter((s) => indexedNext.hasOwnProperty(s.uuid) && indexedPrevious.hasOwnProperty(s.uuid))
        .map((s) => ({
            ...s,
            computedGroupes: s.groupes,
            moyens_contact: sortMoyensContact(s.moyens_contact),
            diff: diffSapeur(s, indexedPrevious[s.uuid]),
        }))
        .filter((s) => s.hors_effectif === false);
    let removed = previous.sapeurs
        .filter((s) => !indexedNext.hasOwnProperty(s.uuid))
        .map((s) => ({ ...s, removed: true, computedGroupes: s.groupes, moyens_contact: sortMoyensContact(s.moyens_contact) }))
        .filter((s) => s.hors_effectif === false);
    return [...updated, ...added, ...removed];
};
