import { Form } from '@inertiajs/react';
import { BookOpen, Plus } from 'lucide-react';
import type { ReactNode } from 'react';
import { useState } from 'react';
import FormField from '@/components/form-field';
import InputError from '@/components/input-error';
import PanelPage from '@/components/panel-page';
import PanelSection from '@/components/panel-section';
import SelectField from '@/components/select-field';
import SubjectDot, { subjectColors } from '@/components/subject-dot';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';
import { dashboard } from '@/routes/admin';
import { index, store, update } from '@/routes/admin/subjects';
import type { SubjectColor } from '@/types';

type Subject = {
    id: number;
    name: string;
    code: string;
    color: SubjectColor;
    is_active: boolean;
    courses_count: number;
};

export default function Subjects({
    subjects,
    colors,
}: {
    subjects: Subject[];
    colors: SubjectColor[];
}) {
    const { t } = useTranslations();

    return (
        <PanelPage
            title={t('subjects.title')}
            heading={t('subjects.title')}
            subtitle={t('subjects.subtitle')}
            action={
                <SubjectDialog colors={colors}>
                    <Button>
                        <Plus />
                        {t('subjects.new')}
                    </Button>
                </SubjectDialog>
            }
        >
            {subjects.length === 0 ? (
                <PanelSection
                    title={t('subjects.title')}
                    icon={BookOpen}
                    emptyText={t('subjects.empty')}
                    emptyAction={
                        <SubjectDialog colors={colors}>
                            <Button variant="outline">
                                {t('subjects.new')}
                            </Button>
                        </SubjectDialog>
                    }
                />
            ) : (
                <ul className="flex flex-col rounded-xl bg-card px-4 sm:px-6">
                    {subjects.map((subject) => (
                        <li
                            key={subject.id}
                            className="flex items-center gap-3 border-b py-3 last:border-b-0"
                        >
                            <SubjectDot color={subject.color} />
                            <div className="min-w-0 flex-1">
                                <p className="font-semibold break-words">
                                    {subject.name}
                                </p>
                                <p className="text-sm text-muted-foreground">
                                    {subject.code} ·{' '}
                                    {subject.courses_count === 1
                                        ? t('subjects.courses_one')
                                        : t('subjects.courses', {
                                              count: subject.courses_count,
                                          })}
                                </p>
                            </div>
                            {!subject.is_active && (
                                <Badge variant="neutral">
                                    {t('subjects.inactive')}
                                </Badge>
                            )}
                            <SubjectDialog subject={subject} colors={colors}>
                                <Button
                                    variant="ghost"
                                    aria-label={t('subjects.edit_subject', {
                                        name: subject.name,
                                    })}
                                >
                                    {t('subjects.edit')}
                                </Button>
                            </SubjectDialog>
                        </li>
                    ))}
                </ul>
            )}
        </PanelPage>
    );
}

function SubjectDialog({
    subject,
    colors,
    children,
}: {
    subject?: Subject;
    colors: SubjectColor[];
    children: ReactNode;
}) {
    const { t } = useTranslations();
    const [open, setOpen] = useState(false);

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger asChild>{children}</DialogTrigger>
            <DialogContent className="max-h-[calc(100dvh-2rem)] overflow-y-auto">
                <DialogTitle>
                    {subject ? t('subjects.edit_title') : t('subjects.new')}
                </DialogTitle>
                <DialogDescription>{t('subjects.form_text')}</DialogDescription>
                <Form
                    {...(subject ? update.form(subject.id) : store.form())}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setOpen(false)}
                    className="flex flex-col gap-5"
                >
                    {({ processing, errors }) => (
                        <>
                            <FormField
                                name="name"
                                label={t('subjects.name')}
                                defaultValue={subject?.name}
                                required
                                maxLength={100}
                                autoComplete="off"
                                error={errors.name}
                            />
                            <FormField
                                name="code"
                                label={t('subjects.code')}
                                defaultValue={subject?.code}
                                required
                                maxLength={10}
                                autoComplete="off"
                                className="uppercase"
                                help={t('subjects.code_help')}
                                error={errors.code}
                            />
                            <fieldset>
                                <legend className="mb-1 text-sm font-medium">
                                    {t('subjects.color')}
                                </legend>
                                <div className="flex flex-wrap">
                                    {colors.map((color) => (
                                        <label
                                            key={color}
                                            className="flex size-11 cursor-pointer items-center justify-center"
                                        >
                                            <input
                                                type="radio"
                                                name="color"
                                                value={color}
                                                defaultChecked={
                                                    color ===
                                                    (subject?.color ??
                                                        colors[0])
                                                }
                                                aria-label={t(
                                                    `subjects.colors.${color}`,
                                                )}
                                                className="peer sr-only"
                                            />
                                            <span
                                                aria-hidden
                                                className={cn(
                                                    'size-7 rounded-full ring-offset-2 ring-offset-card peer-checked:ring-2 peer-checked:ring-foreground peer-focus-visible:ring-[3px] peer-focus-visible:ring-ring',
                                                    subjectColors[color],
                                                )}
                                            />
                                        </label>
                                    ))}
                                </div>
                                <InputError message={errors.color} />
                            </fieldset>
                            {subject && (
                                <SelectField
                                    name="is_active"
                                    label={t('subjects.status')}
                                    defaultValue={subject.is_active ? '1' : '0'}
                                    error={errors.is_active}
                                >
                                    <option value="1">
                                        {t('subjects.active')}
                                    </option>
                                    <option value="0">
                                        {t('subjects.inactive')}
                                    </option>
                                </SelectField>
                            )}
                            <DialogFooter>
                                <Button loading={processing}>
                                    {t('common.save')}
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}

Subjects.layout = {
    breadcrumbs: [
        { title: 'nav.dashboard', href: dashboard() },
        { title: 'subjects.title', href: index() },
    ],
};
