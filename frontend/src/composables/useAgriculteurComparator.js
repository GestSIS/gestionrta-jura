import { formatPhoneNumber } from './usePhoneFormatter';
import { groupedByData } from '../tools';

export const flattenAgriculteurs = (agriculteurs) => {
    return agriculteurs
        .flatMap((agriculteur) =>
            agriculteur.moyens_contact.map((moyen) => ({
                ...agriculteur,
                moyen_contact: moyen,
            })),
        )
        .map((agriculteur, index) => ({ ...agriculteur, globalTri: index + 1 }));
};

const capacitesKey = (agriculteur) =>
    (agriculteur.capacites ?? [])
        .map((c) => c.capacite)
        .join(',');

const hasFieldChanges = (current, previous) =>
    current.agriculteur !== previous.agriculteur ||
    current.lieudit !== previous.lieudit ||
    capacitesKey(current) !== capacitesKey(previous);

const upperCommunes = (agriculteurs) =>
    agriculteurs.map((agriculteur) => ({
        ...agriculteur,
        communes: (agriculteur.communes ?? '').toUpperCase(),
    }));

export const compare = (previous, next) => {
    const groupedNext = groupedByData(upperCommunes(next), 'communes');
    const groupedPrevious = groupedByData(upperCommunes(previous), 'communes');

    const flattened = Object.fromEntries(
        Object.entries(groupedNext).map(([key, value]) => {
            const flattenedAgriculteurs = flattenAgriculteurs(value);
            const flattenedReference = flattenAgriculteurs(groupedPrevious[key] || []);

            const previousNums = Object.fromEntries(
                flattenedReference.map((a) => [formatPhoneNumber(a.moyen_contact.numero), a]),
            );
            const newNums = Object.fromEntries(
                flattenedAgriculteurs.map((a) => [formatPhoneNumber(a.moyen_contact.numero), a]),
            );

            const nb = Math.max(flattenedAgriculteurs.length, flattenedReference.length);
            const compared = Array.from({ length: nb }, (n, i) => i).flatMap((i) => {
                const agriculteur = flattenedAgriculteurs[i] ?? null;
                const previous = flattenedReference[i] ?? null;

                const previousNum =
                    agriculteur !== null
                        ? (previousNums[formatPhoneNumber(agriculteur.moyen_contact.numero)]?.globalTri ?? null)
                        : null;
                const newNum =
                    previous !== null
                        ? (newNums[formatPhoneNumber(previous.moyen_contact.numero)]?.globalTri ?? null)
                        : null;

                const isMoved =
                    agriculteur !== null && previousNum !== null && previousNum !== agriculteur.globalTri;
                const isNew = agriculteur !== null && previousNum === null;

                const previousMatch =
                    agriculteur !== null
                        ? (previousNums[formatPhoneNumber(agriculteur.moyen_contact.numero)] ?? null)
                        : null;
                const isModified =
                    agriculteur !== null &&
                    !isNew &&
                    previousMatch !== null &&
                    hasFieldChanges(agriculteur, previousMatch);

                return [
                    agriculteur !== null
                        ? {
                            ...agriculteur,
                            isNew,
                            isMoved,
                            isModified,
                            previous: previousMatch,
                        }
                        : null,
                    previous !== null && newNum === null
                        ? { ...previous, isNew: false, isMoved: false, isModified: false, isRemoved: true }
                        : null,
                ]
                    .filter((a) => a !== null);
            });

            return [key, compared];
        }),
    );
    return flattened;
};
