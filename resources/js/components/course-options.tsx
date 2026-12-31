import { useTranslations } from '@/hooks/use-translations';
import type { CourseOption } from '@/types';

/** Cursos con los lugares que quedan. Los llenos no se pueden elegir, salvo el curso actual. */
export default function CourseOptions({
    courses,
    current,
}: {
    courses: CourseOption[];
    current?: number;
}) {
    const { t } = useTranslations();

    return courses.map(({ id, name, available }) => (
        <option
            key={id}
            value={id}
            disabled={available === 0 && id !== current}
        >
            {available === null || id === current
                ? name
                : available === 0
                  ? t('enrollments.option_full', { course: name })
                  : t('enrollments.option_available', {
                        course: name,
                        count: available,
                    })}
        </option>
    ));
}
