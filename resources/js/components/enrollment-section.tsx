import { Form, Link } from '@inertiajs/react';
import { School } from 'lucide-react';
import CourseOptions from '@/components/course-options';
import CredentialsToggle, {
    CredentialsBadge,
} from '@/components/credentials-toggle';
import EmptyState from '@/components/empty-state';
import SelectField from '@/components/select-field';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { create as createCourse } from '@/routes/admin/courses';
import { store, update } from '@/routes/admin/enrollments';
import type { CourseOption, EnrollmentStatus } from '@/types';

export type StudentEnrollment = {
    id: number;
    course_id: number;
    status: EnrollmentStatus;
    enrolled_on: string;
    credentials_delivered: boolean;
};

const statuses: EnrollmentStatus[] = ['active', 'withdrawn', 'transferred'];

/** Curso del estudiante en la gestión activa, dentro de su ficha. */
export default function EnrollmentSection({
    studentId,
    studentName,
    enrollment,
    courses,
}: {
    studentId: number;
    studentName: string;
    enrollment: StudentEnrollment | null;
    courses: CourseOption[];
}) {
    const { t } = useTranslations();

    return (
        <section className="flex min-w-0 flex-col gap-4 rounded-xl bg-card p-4 sm:p-6 xl:col-span-2">
            <div>
                <h2 className="text-[22px] leading-tight font-bold">
                    {t('enrollments.section')}
                </h2>
                <p className="mt-1 text-sm text-muted-foreground">
                    {enrollment
                        ? t('enrollments.section_text', {
                              date: enrollment.enrolled_on,
                          })
                        : t('enrollments.section_empty')}
                </p>
            </div>

            {courses.length === 0 ? (
                <EmptyState
                    icon={School}
                    text={t('enrollments.no_courses')}
                    action={
                        <Button variant="outline" asChild>
                            <Link href={createCourse()}>
                                {t('courses.new')}
                            </Link>
                        </Button>
                    }
                />
            ) : (
                <Form
                    key={enrollment?.id ?? 'new'}
                    {...(enrollment
                        ? update.form(enrollment.id)
                        : store.form(studentId))}
                    options={{ preserveScroll: true }}
                    className="flex flex-col gap-5"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-5 sm:grid-cols-2">
                                <SelectField
                                    name="course_id"
                                    label={t('enrollments.course')}
                                    defaultValue={enrollment?.course_id ?? ''}
                                    required
                                    error={errors.course_id}
                                >
                                    {!enrollment && (
                                        <option value="">
                                            {t('enrollments.choose_course')}
                                        </option>
                                    )}
                                    <CourseOptions
                                        courses={courses}
                                        current={enrollment?.course_id}
                                    />
                                </SelectField>
                                {enrollment && (
                                    <SelectField
                                        name="status"
                                        label={t('enrollments.status')}
                                        defaultValue={enrollment.status}
                                        help={t('enrollments.status_help')}
                                        error={errors.status}
                                    >
                                        {statuses.map((status) => (
                                            <option key={status} value={status}>
                                                {t(
                                                    `enrollments.statuses.${status}`,
                                                )}
                                            </option>
                                        ))}
                                    </SelectField>
                                )}
                            </div>
                            <Button className="self-start" loading={processing}>
                                {enrollment
                                    ? t('common.save')
                                    : t('enrollments.enroll')}
                            </Button>
                        </>
                    )}
                </Form>
            )}

            {enrollment && (
                <div className="flex flex-wrap items-center gap-x-3 gap-y-1 border-t pt-4">
                    <span className="text-sm font-semibold">
                        {t('enrollments.credentials')}
                    </span>
                    <CredentialsBadge
                        delivered={enrollment.credentials_delivered}
                    />
                    <CredentialsToggle
                        enrollmentId={enrollment.id}
                        name={studentName}
                        delivered={enrollment.credentials_delivered}
                    />
                </div>
            )}
        </section>
    );
}
