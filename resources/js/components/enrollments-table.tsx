import { Link } from '@inertiajs/react';
import CredentialsToggle, {
    CredentialsBadge,
} from '@/components/credentials-toggle';
import { Badge } from '@/components/ui/badge';
import { useTranslations } from '@/hooks/use-translations';
import { edit } from '@/routes/admin/users';
import type { EnrollmentSummary } from '@/types';

/** Con `actions`, permite marcar la entrega de credenciales en cada fila. */
export default function EnrollmentsTable({
    enrollments,
    actions = false,
}: {
    enrollments: EnrollmentSummary[];
    actions?: boolean;
}) {
    const { t } = useTranslations();
    const header = 'px-2 py-2.5 font-semibold';

    return (
        <table className="w-full text-[15px]">
            <thead>
                <tr className="border-b text-left text-[13px] text-muted-foreground">
                    <th className={header}>{t('enrollments.student')}</th>
                    <th className={`${header} hidden sm:table-cell`}>
                        {t('enrollments.course')}
                    </th>
                    <th className={`${header} hidden md:table-cell`}>
                        {t('enrollments.date')}
                    </th>
                    <th className={header}>{t('enrollments.credentials')}</th>
                </tr>
            </thead>
            <tbody>
                {enrollments.map((item) => (
                    <tr key={item.id} className="border-b last:border-b-0">
                        <td className="px-2 py-2">
                            <Link
                                href={edit(item.user_id)}
                                className="inline-flex min-h-11 items-center font-semibold break-words hover:underline"
                            >
                                {item.name}
                            </Link>
                            <span className="block text-sm text-muted-foreground sm:hidden">
                                {item.course}
                            </span>
                            {item.status !== 'active' && (
                                <Badge variant="neutral" className="sm:ml-2">
                                    {t(`enrollments.statuses.${item.status}`)}
                                </Badge>
                            )}
                        </td>
                        <td className="hidden px-2 py-2 sm:table-cell">
                            {item.course}
                        </td>
                        <td className="hidden px-2 py-2 text-muted-foreground md:table-cell">
                            {item.enrolled_on}
                        </td>
                        <td className="px-2 py-2">
                            <div className="flex flex-col items-start lg:flex-row lg:items-center lg:justify-between lg:gap-2">
                                <CredentialsBadge
                                    delivered={item.credentials_delivered}
                                />
                                {actions && (
                                    <div className="-ml-3 lg:ml-0 [&_button]:px-3 [&_button]:text-left [&_button]:whitespace-normal">
                                        <CredentialsToggle
                                            enrollmentId={item.id}
                                            name={item.name}
                                            delivered={
                                                item.credentials_delivered
                                            }
                                        />
                                    </div>
                                )}
                            </div>
                        </td>
                    </tr>
                ))}
            </tbody>
        </table>
    );
}
