import SectionHeading from '@/components/landing/section-heading';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';
import type { NewsItem } from '@/types';

const stripes = ['bg-primary', 'bg-turquoise', 'bg-foreground'];

export default function News({ news }: { news: NewsItem[] }) {
    const { t } = useTranslations();

    return (
        <section id="noticias" className="px-4 py-16 sm:px-6 sm:py-24">
            <div className="mx-auto flex max-w-[1240px] flex-col gap-8">
                <SectionHeading
                    label={t('landing.nav.news')}
                    title={t('landing.news.title')}
                />
                {news.length === 0 && (
                    <p className="text-muted-foreground">
                        {t('landing.news.empty')}
                    </p>
                )}
                <div className="grid gap-5 md:grid-cols-3">
                    {news.map((item, index) => (
                        <article
                            key={item.id}
                            className="overflow-hidden rounded-xl border bg-card"
                        >
                            <div
                                className={cn(
                                    'h-2.5',
                                    stripes[index % stripes.length],
                                )}
                            />
                            <div className="flex flex-col gap-2.5 p-6">
                                <span className="text-[13px] text-muted-foreground">
                                    {item.date}
                                </span>
                                <h3 className="text-[21px] leading-tight font-bold">
                                    {item.title}
                                </h3>
                                <p className="text-[15px] leading-[1.6] text-muted-foreground">
                                    {item.excerpt}
                                </p>
                            </div>
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}
