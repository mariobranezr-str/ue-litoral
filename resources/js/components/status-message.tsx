export default function StatusMessage({ message }: { message?: string }) {
    return message ? (
        <p
            role="status"
            className="rounded-md bg-success px-3.5 py-3 text-sm font-medium text-success-foreground"
        >
            {message}
        </p>
    ) : null;
}
