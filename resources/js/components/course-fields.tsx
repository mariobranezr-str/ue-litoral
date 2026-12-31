import FormField from '@/components/form-field';
import SelectField from '@/components/select-field';
import { useTranslations } from '@/hooks/use-translations';
import type { CourseFormData, GradeLevelOption, TeacherOption } from '@/types';

const levels = ['primary', 'secondary'] as const;

export default function CourseFields({
    course,
    gradeLevels,
    teachers,
    errors,
}: {
    course?: CourseFormData;
    gradeLevels: GradeLevelOption[];
    teachers: TeacherOption[];
    errors: Record<string, string>;
}) {
    const { t } = useTranslations();

    return (
        <>
            <SelectField
                name="grade_level_id"
                label={t('courses.grade')}
                defaultValue={course?.grade_level_id}
                error={errors.grade_level_id}
            >
                {levels.map((level) => (
                    <optgroup key={level} label={t(`courses.${level}`)}>
                        {gradeLevels
                            .filter((grade) => grade.level === level)
                            .map((grade) => (
                                <option key={grade.id} value={grade.id}>
                                    {grade.name}
                                </option>
                            ))}
                    </optgroup>
                ))}
            </SelectField>
            <FormField
                name="parallel"
                label={t('courses.parallel')}
                defaultValue={course?.parallel}
                required
                maxLength={1}
                autoComplete="off"
                autoCapitalize="characters"
                className="uppercase"
                help={t('courses.parallel_help')}
                error={errors.parallel}
            />
            <FormField
                name="capacity"
                type="number"
                inputMode="numeric"
                min={1}
                max={99}
                label={t('courses.capacity')}
                defaultValue={course?.capacity ?? ''}
                error={errors.capacity}
            />
            <SelectField
                name="homeroom_teacher_id"
                label={t('courses.homeroom_teacher')}
                defaultValue={course?.homeroom_teacher_id ?? ''}
                error={errors.homeroom_teacher_id}
            >
                <TeacherOptions teachers={teachers} />
            </SelectField>
        </>
    );
}

export function TeacherOptions({ teachers }: { teachers: TeacherOption[] }) {
    const { t } = useTranslations();

    return (
        <>
            <option value="">{t('courses.no_teacher')}</option>
            {teachers.map((teacher) => (
                <option key={teacher.id} value={teacher.id}>
                    {teacher.is_active
                        ? teacher.name
                        : t('courses.teacher_inactive', {
                              name: teacher.name,
                          })}
                </option>
            ))}
        </>
    );
}
