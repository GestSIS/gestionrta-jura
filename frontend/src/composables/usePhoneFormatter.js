export const formatPhoneNumber = (numero, defaultCountryCode = '+41') => {
    if (!numero) return '';
    let numStr = numero.toString()
        // Caractères de formatage Unicode invisibles (ex: marques bidi copiées depuis WhatsApp/contacts)
        .replace(/[\u200B-\u200F\u202A-\u202E\u2066-\u2069]/g, '')
        .replace(/\s+/g, '')
        .replaceAll('.', '')
        .replaceAll('/', '');
    if (numStr[0] !== '+') {
        // Si commence par 00, c'est un indicatif international
        if (numStr.startsWith('00')) {
            numStr = '+' + numStr.slice(2);
        } else {
            // Sinon, utiliser le code pays par défaut
            numStr = defaultCountryCode + numStr.slice(1);
        }
    }
    if (numStr.length === 12) {
        numStr = `${numStr.slice(0, 3)} ${numStr.slice(3, 5)} ${numStr.slice(5, 8)} ${numStr.slice(8, 10)} ${numStr.slice(10, 12)}`;
    }
    return numStr;
};

// Ordre d'affichage commun (dashboard et comparaison des demandes) : par type puis par numéro
export const sortMoyensContact = (moyensContact) =>
    [...(moyensContact ?? [])].sort((a, b) =>
        ((a.type ?? '') + formatPhoneNumber(a.numero)).localeCompare((b.type ?? '') + formatPhoneNumber(b.numero)),
    );
