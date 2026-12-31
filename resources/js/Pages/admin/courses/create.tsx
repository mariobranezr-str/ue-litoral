import { Form, Link } from '@inertiajs/react';
import CourseFields from '@/components/course-fields';
import PanelPage from '@/components/panel-page';
import SelectField from '@/components/select-field';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import { create, index, store } from '@/routes/admin/courses';
import type { GradeLevelOption, TeacherOption } from '@/types';

export default function CreateCourse({
    gradeLevels,
    teachers,
    copyOptions,
}: {
    gradeLevels: GradeLevelOption[];
    teachers: TeacherOption[];
    copyOptions: { id: number; name: string }[];
}) {
    const { t } = useTranslations();

    return (
        <PanelPage
            title={t('courses.new')}
            heading={t('courses.new')}
            subtitle={t('courses.create_text')}
        >
            <Form
                {...store.form()}
                className="flex max-w-3xl flex-col gap-6 rounded-xl border bg-card p-4 sm:p-6"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-5 sm:grid-cols-2">
                            <CourseFields
                                gradeLevels={gradeLevels}
                                teachers={teachers}
                                errors={errors}
                            />
                            {copyOptions.length > 0 && (
                                <SelectField
                                    name="copy_from"
                                    label={t('courses.copy_from')}
                                    help={t('courses.copy_help')}
                                    error={errors.copy_from}
                                >
                                    <option value="">
                                        {t('courses.copy_none')}
                                    </option>
                                    {copyOptions.map((course) => (
                                        <option
                                            key={course.id}
                                            value={course.id}
                                        >
                                            {course.name}
                                        </option>
                                    ))}
                                </SelectField>
                            )}
                        </div>
                        <div className="flex flex-wrap gap-3">
                            <Button disabled={processing}>
                                {t('courses.create')}
                            </Button>
                            <Button variant="secondary" asChild>
                                <Link href={index()}>{t('common.cancel')}</Link>
                            </Button>
                        </div>
                    </>
                )}
            </Form>
        </PanelPage>
    );
}

CreateCourse.layout = {
    breadcrumbs: [
        { title: 'nav.dashboard', href: dashboard() },
        { title: 'courses.title', href: index() },
        { title: 'courses.new', href: create() },
    ],
};
