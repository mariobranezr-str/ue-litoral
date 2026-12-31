import { Form } from '@inertiajs/react';
import FormField from '@/components/form-field';
import PanelPage from '@/components/panel-page';
import SelectField from '@/components/select-field';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import { edit, gradingScale, update } from '@/routes/admin/school-year';

type Props = {
    year: {
        name: string;
        starts_on: string;
        ends_on: string;
        terms: {
            number: number;
            name: string;
            starts_on: string;
            ends_on: string;
        }[];
    };
    scale: {
        min_score: number;
        max_score: number;
        passing_score: number;
        decimals: number;
        rounding: string;
    };
    canUpdateScale: boolean;
};

export default function SchoolYear({ year, scale, canUpdateScale }: Props) {
    const { t } = useTranslations();

    return (
        <PanelPage
            title={t('school_year.title')}
            heading={t('school_year.heading', { year: year.name })}
            subtitle={t('school_year.subtitle')}
        >
            <div className="grid items-start gap-6 xl:grid-cols-3">
                <section className="flex min-w-0 flex-col gap-5 rounded-xl border bg-card p-4 sm:p-6 xl:col-span-2">
                    <h2 className="text-[22px] leading-tight font-bold">
                        {t('school_year.dates')}
                    </h2>
                    <Form
                        {...update.form()}
                        options={{ preserveScroll: true }}
                        className="flex flex-col gap-6"
                    >
                        {({ processing, errors }) => (
                            <>
                                <div className="grid gap-5 sm:grid-cols-2">
                                    <FormField
                                        name="starts_on"
                                        type="date"
                                        required
                                        label={t('school_year.starts_on')}
                                        defaultValue={year.starts_on}
                                        error={errors.starts_on}
                                    />
                                    <FormField
                                        name="ends_on"
                                        type="date"
                                        required
                                        label={t('school_year.ends_on')}
                                        defaultValue={year.ends_on}
                                        error={errors.ends_on}
                                    />
                                </div>
                                {year.terms.map((term) => (
                                    <fieldset
                                        key={term.number}
                                        className="border-t pt-4"
                                    >
                                        <legend className="float-left mb-3 w-full font-semibold">
                                            {term.name}
                                        </legend>
                                        <div className="clear-both grid gap-5 sm:grid-cols-2">
                                            <FormField
                                                name={`term_${term.number}_starts_on`}
                                                type="date"
                                                required
                                                label={t(
                                                    'school_year.term_starts_on',
                                                )}
                                                defaultValue={term.starts_on}
                                                error={
                                                    errors[
                                                        `term_${term.number}_starts_on`
                                                    ]
                                                }
                                            />
                                            <FormField
                                                name={`term_${term.number}_ends_on`}
                                                type="date"
                                                required
                                                label={t(
                                                    'school_year.term_ends_on',
                                                )}
                                                defaultValue={term.ends_on}
                                                error={
                                                    errors[
                                                        `term_${term.number}_ends_on`
                                                    ]
                                                }
                                            />
                                        </div>
                                    </fieldset>
                                ))}
                                <Button
                                    className="self-start"
                                    disabled={processing}
                                >
                                    {t('common.save')}
                                </Button>
                            </>
                        )}
                    </Form>
                </section>

                <section className="flex min-w-0 flex-col gap-5 rounded-xl border bg-card p-4 sm:p-6">
                    <div>
                        <h2 className="text-[22px] leading-tight font-bold">
                            {t('school_year.scale')}
                        </h2>
                        <p className="mt-1 text-sm text-muted-foreground">
                            {t(
                                canUpdateScale
                                    ? 'school_year.scale_help'
                                    : 'school_year.scale_locked',
                            )}
                        </p>
                    </div>
                    {canUpdateScale ? (
                        <ScaleForm scale={scale} />
                    ) : (
                        <ScaleSummary scale={scale} />
                    )}
                </section>
            </div>
        </PanelPage>
    );
}

const scores = ['min_score', 'max_score', 'passing_score'] as const;

function ScaleForm({ scale }: Pick<Props, 'scale'>) {
    const { t } = useTranslations();

    return (
        <Form
            {...gradingScale.form()}
            options={{ preserveScroll: true }}
            className="flex flex-col gap-5"
        >
            {({ processing, errors }) => (
                <>
                    {scores.map((field) => (
                        <FormField
                            key={field}
                            name={field}
                            type="number"
                            inputMode="decimal"
                            step="0.01"
                            min={0}
                            max={999}
                            required
                            label={t(`school_year.${field}`)}
                            defaultValue={scale[field]}
                            error={errors[field]}
                        />
                    ))}
                    <SelectField
                        name="decimals"
                        label={t('school_year.decimals')}
                        defaultValue={scale.decimals}
                        error={errors.decimals}
                    >
                        {[0, 1, 2].map((decimals) => (
                            <option key={decimals}>{decimals}</option>
                        ))}
                    </SelectField>
                    <SelectField
                        name="rounding"
                        label={t('school_year.rounding')}
                        defaultValue={scale.rounding}
                        error={errors.rounding}
                    >
                        {['half_up', 'down'].map((rounding) => (
                            <option key={rounding} value={rounding}>
                                {t(`school_year.roundings.${rounding}`)}
                            </option>
                        ))}
                    </SelectField>
                    <Button className="self-start" disabled={processing}>
                        {t('common.save')}
                    </Button>
                </>
            )}
        </Form>
    );
}

function ScaleSummary({ scale }: Pick<Props, 'scale'>) {
    const { t } = useTranslations();
    const rows = [
        ...scores.map((field) => [t(`school_year.${field}`), scale[field]]),
        [t('school_year.decimals'), scale.decimals],
        [
            t('school_year.rounding'),
            t(`school_year.roundings.${scale.rounding}`),
        ],
    ];

    return (
        <dl className="grid gap-3">
            {rows.map(([label, value]) => (
                <div
                    key={label}
                    className="flex justify-between gap-4 text-[15px]"
                >
                    <dt className="text-muted-foreground">{label}</dt>
                    <dd className="text-right font-semibold">{value}</dd>
                </div>
            ))}
        </dl>
    );
}

SchoolYear.layout = {
    breadcrumbs: [
        { title: 'nav.dashboard', href: dashboard() },
        { title: 'school_year.title', href: edit() },
    ],
};
