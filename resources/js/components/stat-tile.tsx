import { useTranslations } from '@/hooks/use-translations';

/** Sin valor muestra «Aún no hay datos»: nunca una cifra inventada. */
export default function StatTile({
    label,
    value = null,
}: {
    label: string;
    value?: number | string | null;
}) {
    const { t } = useTranslations();

    return (
        <div className="flex flex-col gap-1.5 rounded-lg border bg-card p-5">
            <span className="text-[13px] text-muted-foreground">{label}</span>
            {value === null ? (
                <span className="flex min-h-[42px] items-center text-[15px] text-muted-foreground">
                    {t('panel.empty')}
                </span>
            ) : (
                <span className="font-heading text-[34px] leading-tight font-bold">
                    {value}
                </span>
            )}
        </div>
    );
}
