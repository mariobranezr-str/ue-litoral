import { Form } from '@inertiajs/react';
import ConfirmAction from '@/components/confirm-action';
import CourseFields from '@/components/course-fields';
import CourseSubjectsForm from '@/components/course-subjects-form';
import type { CourseSubjectRow } from '@/components/course-subjects-form';
import PanelPage from '@/components/panel-page';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import { destroy, index, update } from '@/routes/admin/courses';
import type { CourseFormData, GradeLevelOption, TeacherOption } from '@/types';

export default function EditCourse({
    course,
    gradeLevels,
    teachers,
    subjects,
}: {
    course: CourseFormData & { id: number; name: string };
    gradeLevels: GradeLevelOption[];
    teachers: TeacherOption[];
    subjects: CourseSubjectRow[];
}) {
    const { t } = useTranslations();

    return (
        <PanelPage
            title={course.name}
            heading={course.name}
            subtitle={
                gradeLevels.find((grade) => grade.id === course.grade_level_id)
                    ?.name ?? ''
            }
            action={
                <ConfirmAction
                    destructive
                    form={destroy.form(course.id)}
                    label={t('courses.delete')}
                    text={t('courses.delete_text', { name: course.name })}
                />
            }
        >
            <div className="grid items-start gap-6 xl:grid-cols-3">
                <section className="flex min-w-0 flex-col gap-4 rounded-xl border bg-card p-4 sm:p-6 xl:order-2">
                    <h2 className="text-[22px] leading-tight font-bold">
                        {t('courses.data')}
                    </h2>
                    <Form
                        key={course.id}
                        {...update.form(course.id)}
                        options={{ preserveScroll: true }}
                        className="flex flex-col gap-5"
                    >
                        {({ processing, errors }) => (
                            <>
                                <CourseFields
                                    course={course}
                                    gradeLevels={gradeLevels}
                                    teachers={teachers}
                                    errors={errors}
                                />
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

                <section className="flex min-w-0 flex-col gap-4 rounded-xl border bg-card p-4 sm:p-6 xl:col-span-2">
                    <div>
                        <h2 className="text-[22px] leading-tight font-bold">
                            {t('courses.subjects')}
                        </h2>
                        <p className="mt-1 text-sm text-muted-foreground">
                            {t('courses.subjects_help')}
                        </p>
                    </div>
                    <CourseSubjectsForm
                        key={course.id}
                        courseId={course.id}
                        subjects={subjects}
                        teachers={teachers}
                    />
                </section>
            </div>
        </PanelPage>
    );
}

EditCourse.layout = {
    breadcrumbs: [
        { title: 'nav.dashboard', href: dashboard() },
        { title: 'courses.title', href: index() },
    ],
};
