/** «2027-04-05» → «05/04/2027». */
export const toDisplayDate = (iso: string) =>
    iso.split('-').reverse().join('/');

/** «05/04/2027» → «2027-04-05»; nulo si está incompleta o no existe (31/02). */
export function toIsoDate(text: string): string | null {
    const match = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(text);

    if (!match) {
        return null;
    }

    const iso = `${match[3]}-${match[2]}-${match[1]}`;
    const date = new Date(`${iso}T00:00:00Z`);

    return !Number.isNaN(date.getTime()) && date.toISOString().startsWith(iso)
        ? iso
        : null;
}

/** Pone las barras mientras se escribe. También acepta «5/4/2027». */
export function maskDate(text: string, previous: string): string {
    let value = text.replace(/[^\d/]/g, '');

    // Al borrar no se completa nada: estorbaría al corregir.
    if (value.length > previous.length) {
        value = value
            .replace(/^(\d)\//, '0$1/')
            .replace(/^(\d{2}\/)(\d)\//, (_, day, month) => `${day}0${month}/`);
    }

    return value
        .replace(/^(\d{2})(\d)/, '$1/$2')
        .replace(/^(\d{2}\/\d{2})(\d)/, '$1/$2')
        .slice(0, 10);
}
