import type { InertiaLinkProps } from '@inertiajs/vue3';
import type { IconComponent } from '@/components/icons';

export type BreadcrumbItem = {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
};

export type NavItem = {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: IconComponent;
    isActive?: boolean;
};
