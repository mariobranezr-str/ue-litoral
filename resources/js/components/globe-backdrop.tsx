/**
 * Globo con anillo del diseño aprobado; solo decorativo.
 * En pantallas chicas queda detrás del texto: se atenúa para no quitarle contraste.
 */
export default function GlobeBackdrop() {
    return (
        <div
            aria-hidden="true"
            className="pointer-events-none absolute inset-0 overflow-hidden opacity-25 xl:opacity-100"
        >
            <div className="absolute top-[120px] -right-[90px] size-[360px] rounded-full bg-[radial-gradient(circle_at_32%_28%,#8FF3F4_0%,#1BC5C9_22%,#1F5BD8_58%,#0D2546_100%)] opacity-90" />
            <div className="absolute top-10 -right-[170px] size-[520px] [transform:rotateX(72deg)] rounded-full border-12 border-turquoise opacity-50" />
        </div>
    );
}
