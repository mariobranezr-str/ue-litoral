import { Link, useForm } from '@inertiajs/react';
import { BookOpen } from 'lucide-react';
import type { FormEvent } from 'react';
import { TeacherOptions } from '@/components/course-fields';
import EmptyState from '@/components/empty-state';
import InputError from '@/components/input-error';
import SubjectDot from '@/components/subject-dot';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { NativeSelect } from '@/components/ui/native-select';
import { useTranslations } from '@/hooks/use-translations';
import { subjects as updateSubjects } from '@/routes/admin/courses';
import { index as subjectsIndex } from '@/routes/admin/subjects';
import type { SubjectColor, TeacherOption } from '@/types';

export type CourseSubjectRow = {
    id: number;
    name: string;
    color: SubjectColor;
    is_active: boolean;
    included: boolean;
    teacher_id: number | null;
    weekly_hours: number | null;
};

type Row = {
    id: number;
    included: boolean;
    teacher_id: string;
    weekly_hours: string;
};

/** Todas las materias del curso se guardan juntas: marcar, elegir docente y horas. */
export default function CourseSubjectsForm({
    courseId,
    subjects,
    teachers,
}: {
    courseId: number;
    subjects: CourseSubjectRow[];
    teachers: TeacherOption[];
}) {
    const { t } = useTranslations();
    const form = useForm<{ rows: Row[] }>({
        rows: subjects.map((subject) => ({
            id: subject.id,
            included: subject.included,
            teacher_id: String(subject.teacher_id ?? ''),
            weekly_hours: String(subject.weekly_hours ?? ''),
        })),
    });
    const { rows } = form.data;
    const included = rows.filter((row) => row.included);
    // El servidor numera los errores según las materias enviadas.
    const errors = form.errors as Record<string, string | undefined>;
    const removed = subjects.filter(
        (subject, index) => subject.included && !rows[index]?.included,
    ).length;

    const change = (id: number, values: Partial<Row>) =>
        form.setData(
            'rows',
            rows.map((row) => (row.id === id ? { ...row, ...values } : row)),
        );

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.transform((data) => ({
            subjects: data.rows
                .filter((row) => row.included)
                .map((row) => ({
                    subject_id: row.id,
                    teacher_id: row.teacher_id || null,
                    weekly_hours: row.weekly_hours,
                })),
        }));
        form.submit(updateSubjects(courseId), { preserveScroll: true });
    };

    if (subjects.length === 0) {
        return (
            <EmptyState
                icon={BookOpen}
                title={t('courses.no_subjects')}
                text={t('courses.subjects_empty')}
                action={
                    <Button variant="outline" asChild>
                        <Link href={subjectsIndex()}>
                            {t('courses.go_to_subjects')}
                        </Link>
                    </Button>
                }
            />
        );
    }

    return (
        <form onSubmit={submit} className="flex flex-col gap-5">
            <ul className="flex flex-col">
                {subjects.map((subject, index) => {
                    const row = rows[index];

                    if (!row) {
                        return null;
                    }

                    const position = included.indexOf(row);
                    const error = (field: string) =>
                        errors[`subjects.${position}.${field}`];

                    return (
                        <li
                            key={subject.id}
                            className="grid items-center gap-3 border-b py-3 last:border-b-0 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_8rem]"
                        >
                            <label className="flex min-h-11 items-center gap-3 font-semibold">
                                <Checkbox
                                    checked={row.included}
                                    onCheckedChange={(checked) =>
                                        change(subject.id, {
                                            included: checked === true,
                                        })
                                    }
                                />
                                <SubjectDot color={subject.color} />
                                <span className="min-w-0 break-words">
                                    {subject.name}
                                    {!subject.is_active && (
                                        <span className="block text-[13px] font-normal text-muted-foreground">
                                            {t('courses.subject_inactive')}
                                        </span>
                                    )}
                                </span>
                            </label>
                            {row.included && (
                                <>
                                    <div className="grid gap-1.5">
                                        <NativeSelect
                                            aria-label={t(
                                                'courses.teacher_for',
                                                { subject: subject.name },
                                            )}
                                            value={row.teacher_id}
                                            onChange={(event) =>
                                                change(subject.id, {
                                                    teacher_id:
                                                        event.target.value,
                                                })
                                            }
                                        >
                                            <TeacherOptions
                                                teachers={teachers}
                                            />
                                        </NativeSelect>
                                        <InputError
                                            message={error('teacher_id')}
                                        />
                                    </div>
                                    <div className="grid gap-1.5">
                                        <div className="relative">
                                            <Input
                                                type="number"
                                                inputMode="numeric"
                                                min={1}
                                                max={40}
                                                required
                                                aria-label={t(
                                                    'courses.hours_for',
                                                    {
                                                        subject: subject.name,
                                                    },
                                                )}
                                                className="pr-18"
                                                value={row.weekly_hours}
                                                onChange={(event) =>
                                                    change(subject.id, {
                                                        weekly_hours:
                                                            event.target.value,
                                                    })
                                                }
                                            />
                                            <span
                                                aria-hidden
                                                className="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-sm text-muted-foreground"
                                            >
                                                {t('courses.hours_unit')}
                                            </span>
                                        </div>
                                        <InputError
                                            message={error('weekly_hours')}
                                        />
                                    </div>
                                </>
                            )}
                            {row.included && (
                                <InputError
                                    className="md:col-span-3"
                                    message={error('subject_id')}
                                />
                            )}
                        </li>
                    );
                })}
            </ul>

            <div className="flex flex-wrap items-center gap-4">
                <Button loading={form.processing} disabled={!form.isDirty}>
                    {t('courses.save_subjects')}
                </Button>
                <p role="status" className="text-sm text-muted-foreground">
                    {removed > 0
                        ? removed === 1
                            ? t('courses.removed_warning_one')
                            : t('courses.removed_warning', { count: removed })
                        : form.isDirty && t('courses.unsaved')}
                </p>
            </div>
        </form>
    );
}
