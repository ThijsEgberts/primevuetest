import { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from 'lucide-vue-next';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon;
    isActive?: boolean;
}

export type AppPageProps<T extends Record<string, unknown> = Record<string, unknown>> = T & {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    sidebarOpen: boolean;
};

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export interface Book {
    id: number;
    title: string;
    year: number;
    code: string;
    country: string;
    type: string;
    created_at: string;
    updated_at: string;
}

export interface MailList {
    listId: string;
    displayName: string;
    listName: string;
    memberCount: number;
    description: string;
    emailAddress: string;
    members?: object[];
}

export interface WebPage {
    id: number;
    title: string;
    slug: string;
    content: string;
    editable: boolean;
    deletable: boolean;
    created_at: string;
    updated_at: string;
    deleted_at?: string;
}

export interface TreeNode {
    id: number | string;
    expanded: boolean;
    label: string;
    children: TreeNode[];
}

export interface FlatTreeNode {
    id: number | string;
    expanded: boolean;
    label: string;
    // children: FlatTreeNode[];
    level?: number;
}
