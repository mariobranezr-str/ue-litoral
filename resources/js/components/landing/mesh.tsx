/** Manchas de color que se mueven despacio detrás de las secciones oscuras. */
export default function Mesh() {
    return (
        <div
            aria-hidden="true"
            className="pointer-events-none absolute inset-[-10%] bg-[radial-gradient(40%_50%_at_15%_20%,rgba(31,91,216,0.55),rgba(31,91,216,0)_70%),radial-gradient(35%_45%_at_85%_30%,rgba(27,197,201,0.4),rgba(27,197,201,0)_70%),radial-gradient(45%_50%_at_60%_95%,rgba(99,102,241,0.32),rgba(99,102,241,0)_70%)] motion-safe:animate-mesh"
        />
    );
}
