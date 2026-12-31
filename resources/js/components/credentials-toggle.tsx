import { Form } from '@inertiajs/react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { credentials } from '@/routes/admin/enrollments';

export function CredentialsBadge({ delivered }: { delivered: boolean }) {
    const { t } = useTranslations();

    return (
        <Badge variant={delivered ? 'success' : 'warning'}>
            {t(delivered ? 'enrollments.delivered' : 'enrollments.pending')}
        </Badge>
    );
}

/** Marca o desmarca la entrega del usuario y la contraseña a la familia. */
export default function CredentialsToggle({
    enrollmentId,
    name,
    delivered,
}: {
    enrollmentId: number;
    name: string;
    delivered: boolean;
}) {
    const { t } = useTranslations();

    return (
        <Form
            {...credentials.form(enrollmentId)}
            options={{ preserveScroll: true }}
        >
            {({ processing }) => (
                <>
                    <input
                        type="hidden"
                        name="delivered"
                        value={delivered ? '0' : '1'}
                    />
                    <Button
                        variant="ghost"
                        disabled={processing}
                        aria-label={t(
                            delivered
                                ? 'enrollments.mark_pending_for'
                                : 'enrollments.mark_delivered_for',
                            { name },
                        )}
                    >
                        {t(
                            delivered
                                ? 'enrollments.mark_pending'
                                : 'enrollments.mark_delivered',
                        )}
                    </Button>
                </>
            )}
        </Form>
    );
}
