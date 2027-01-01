import { Link } from '@inertiajs/react';
import { Plus, School } from 'lucide-react';
import PanelPage from '@/components/panel-page';
import PanelSection from '@/components/panel-section';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import { create, edit, index } from '@/routes/admin/courses';
import type { Level } from '@/types';

type Course = {
    id: number;
    name: string;
    level: Level;
    homeroom_teacher: string | null;
    capacity: number | null;
    students_count: number;
    subjects_count: number;
    unassigned_count: number;
};

const levels: Level[] = ['primary', 'secondary'];

export default function CoursesIndex({
    year,
    courses,
}: {
    year: string;
    courses: Course[];
}) {
    const { t } = useTranslations();

    return (
        <PanelPage
            title={t('courses.title')}
            heading={t('courses.title')}
            subtitle={t('courses.subtitle', { year })}
            action={
                <Button asChild>
                    <Link href={create()}>
                        <Plus />
                        {t('courses.new')}
                    </Link>
                </Button>
            }
        >
            {courses.length === 0 && (
                <PanelSection
                    title={t('courses.title')}
                    icon={School}
                    emptyText={t('courses.empty')}
                    emptyAction={
                        <Button variant="outline" asChild>
                            <Link href={create()}>{t('courses.new')}</Link>
                        </Button>
                    }
                />
            )}
            {levels.map((level) => {
                const items = courses.filter(
                    (course) => course.level === level,
                );

                return (
                    items.length > 0 && (
                        <section key={level} className="flex flex-col gap-3.5">
                            <h2 className="text-[22px] leading-tight font-bold">
                                {t(`courses.${level}`)}
                            </h2>
                            <ul className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                                {items.map((course) => (
                                    <li key={course.id}>
                                        <CourseCard course={course} />
                                    </li>
                                ))}
                            </ul>
                        </section>
                    )
                );
            })}
        </PanelPage>
    );
}

function CourseCard({ course }: { course: Course }) {
    const { t } = useTranslations();
    const { subjects_count: count, unassigned_count: unassigned } = course;

    return (
        <Link
            href={edit(course.id)}
            className="flex h-full flex-col gap-2 rounded-lg border border-transparent bg-card p-5 outline-none hover:border-primary focus-visible:ring-[3px] focus-visible:ring-ring"
        >
            <span className="font-heading text-xl font-bold">
                {course.name}
            </span>
            {course.homeroom_teacher && (
                <span className="text-sm text-muted-foreground">
                    {t('courses.homeroom', { name: course.homeroom_teacher })}
                </span>
            )}
            <span className="text-sm text-muted-foreground">
                {course.capacity !== null
                    ? t('courses.students_of', {
                          count: course.students_count,
                          capacity: course.capacity,
                      })
                    : course.students_count === 1
                      ? t('courses.students_count_one')
                      : t('courses.students_count', {
                            count: course.students_count,
                        })}
            </span>
            <span className="mt-auto flex flex-wrap gap-2 pt-1">
                <Badge variant="neutral">
                    {count === 0
                        ? t('courses.no_subjects')
                        : count === 1
                          ? t('courses.subjects_count_one')
                          : t('courses.subjects_count', { count })}
                </Badge>
                {unassigned > 0 && (
                    <Badge variant="warning">
                        {t('courses.unassigned', { count: unassigned })}
                    </Badge>
                )}
            </span>
        </Link>
    );
}

CoursesIndex.layout = {
    breadcrumbs: [
        { title: 'nav.dashboard', href: dashboard() },
        { title: 'courses.title', href: index() },
    ],
};
