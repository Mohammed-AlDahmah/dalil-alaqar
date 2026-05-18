<template>
    <aside
        :class="[
            'fixed mt-16 flex flex-col lg:mt-0 top-0 px-5 h-screen z-99999 bg-white dark:bg-gray-900 text-gray-900 border-gray-200 dark:border-gray-800',
            // desktop side border على جانب inline-start
            'lg:border-r rtl:lg:border-l rtl:lg:border-r-0',
            // عرض الشريط
            'w-[290px]',
            isExpanded || isHovered ? 'lg:w-[290px]' : 'lg:w-[90px]',
        ]"
        :style="sidebarInlineStyle"
        @mouseenter="!isExpanded && (isHovered = true)"
        @mouseleave="isHovered = false"
    >
        <div
            :class="[
                'py-8 flex',
                !isExpanded && !isHovered
                    ? 'lg:justify-center'
                    : 'justify-start',
            ]"
        >
            <Link href="/">
                <img
                    v-if="isExpanded || isHovered || isMobileOpen"
                    class="dark:hidden"
                    src="/images/logo/logo.svg"
                    alt="Logo"
                    width="150"
                    height="40"
                />
                <img
                    v-if="isExpanded || isHovered || isMobileOpen"
                    class="hidden dark:block"
                    src="/images/logo/logo-dark.svg"
                    alt="Logo"
                    width="150"
                    height="40"
                />
                <img
                    v-else
                    src="/images/logo/logo-icon.svg"
                    alt="Logo"
                    width="32"
                    height="32"
                />
            </Link>
        </div>
        <div
            class="flex flex-col overflow-y-auto duration-300 ease-linear h-[calc(100vh-120px)] custom-scrollbar"
        >
            <nav class="mb-6 pb-10">
                <div class="flex flex-col gap-4">
                    <div
                        v-for="(menuGroup, groupIndex) in menuGroups"
                        :key="groupIndex"
                    >
                        <h2
                            :class="[
                                'mb-4 text-xs uppercase flex leading-[20px] text-gray-400',
                                !isExpanded && !isHovered
                                    ? 'lg:justify-center'
                                    : 'justify-start',
                            ]"
                        >
                            <template
                                v-if="isExpanded || isHovered || isMobileOpen"
                            >
                                {{ menuGroup.title }}
                            </template>
                            <HorizontalDots v-else />
                        </h2>
                        <ul class="flex flex-col gap-4">
                            <li
                                v-for="(item, index) in menuGroup.items"
                                :key="item.name"
                            >
                                <button
                                    v-if="item.subItems"
                                    @click="toggleSubmenu(groupIndex, index)"
                                    :class="[
                                        'menu-item group w-full',
                                        {
                                            'menu-item-active': isSubmenuOpen(
                                                groupIndex,
                                                index,
                                            ),
                                            'menu-item-inactive':
                                                !isSubmenuOpen(
                                                    groupIndex,
                                                    index,
                                                ),
                                        },
                                        !isExpanded && !isHovered
                                            ? 'lg:justify-center'
                                            : 'lg:justify-start',
                                    ]"
                                >
                                    <span
                                        :class="[
                                            isSubmenuOpen(groupIndex, index)
                                                ? 'menu-item-icon-active'
                                                : 'menu-item-icon-inactive',
                                        ]"
                                    >
                                        <component :is="item.icon" />
                                    </span>
                                    <span
                                        v-if="
                                            isExpanded ||
                                            isHovered ||
                                            isMobileOpen
                                        "
                                        class="menu-item-text"
                                        >{{ item.name }}</span
                                    >
                                    <ChevronDownIcon
                                        v-if="
                                            isExpanded ||
                                            isHovered ||
                                            isMobileOpen
                                        "
                                        :class="[
                                            'ml-auto w-5 h-5 transition-transform duration-200',
                                            {
                                                'rotate-180 text-brand-500':
                                                    isSubmenuOpen(
                                                        groupIndex,
                                                        index,
                                                    ),
                                            },
                                        ]"
                                    />
                                </button>
                                <Link
                                    v-else-if="item.path"
                                    :href="item.path"
                                    :class="[
                                        'menu-item group',
                                        {
                                            'menu-item-active': isActive(
                                                item.path,
                                            ),
                                            'menu-item-inactive': !isActive(
                                                item.path,
                                            ),
                                        },
                                    ]"
                                >
                                    <span
                                        :class="[
                                            isActive(item.path)
                                                ? 'menu-item-icon-active'
                                                : 'menu-item-icon-inactive',
                                        ]"
                                    >
                                        <component :is="item.icon" />
                                    </span>
                                    <span
                                        v-if="
                                            isExpanded ||
                                            isHovered ||
                                            isMobileOpen
                                        "
                                        class="menu-item-text"
                                        >{{ item.name }}</span
                                    >
                                </Link>
                                <transition
                                    @enter="startTransition"
                                    @after-enter="endTransition"
                                    @before-leave="startTransition"
                                    @after-leave="endTransition"
                                >
                                    <div
                                        v-show="
                                            isSubmenuOpen(groupIndex, index) &&
                                            (isExpanded ||
                                                isHovered ||
                                                isMobileOpen)
                                        "
                                    >
                                        <ul class="mt-2 space-y-1 ml-9">
                                            <li
                                                v-for="subItem in item.subItems"
                                                :key="subItem.name"
                                            >
                                                <Link
                                                    :href="subItem.path"
                                                    :class="[
                                                        'menu-dropdown-item',
                                                        {
                                                            'menu-dropdown-item-active':
                                                                isActive(
                                                                    subItem.path,
                                                                ),
                                                            'menu-dropdown-item-inactive':
                                                                !isActive(
                                                                    subItem.path,
                                                                ),
                                                        },
                                                    ]"
                                                >
                                                    {{ subItem.name }}
                                                    <span
                                                        class="flex items-center gap-1 ml-auto"
                                                    >
                                                        <span
                                                            v-if="subItem.new"
                                                            :class="[
                                                                'menu-dropdown-badge',
                                                                {
                                                                    'menu-dropdown-badge-active':
                                                                        isActive(
                                                                            subItem.path,
                                                                        ),
                                                                    'menu-dropdown-badge-inactive':
                                                                        !isActive(
                                                                            subItem.path,
                                                                        ),
                                                                },
                                                            ]"
                                                        >
                                                            {{
                                                                t("common.new")
                                                            }}
                                                        </span>
                                                        <span
                                                            v-if="subItem.pro"
                                                            :class="[
                                                                'menu-dropdown-badge',
                                                                {
                                                                    'menu-dropdown-badge-active':
                                                                        isActive(
                                                                            subItem.path,
                                                                        ),
                                                                    'menu-dropdown-badge-inactive':
                                                                        !isActive(
                                                                            subItem.path,
                                                                        ),
                                                                },
                                                            ]"
                                                        >
                                                            {{
                                                                t("common.pro")
                                                            }}
                                                        </span>
                                                    </span>
                                                </Link>
                                            </li>
                                        </ul>
                                    </div>
                                </transition>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </aside>
</template>

<script setup>
import { computed } from "vue";
import { useI18n } from "vue-i18n";
import { Link, usePage } from "@inertiajs/vue3";
import {
    GridIcon,
    UserCircleIcon,
    ChevronDownIcon,
    HorizontalDots,
    BuildingIcon,
    HistoryIcon,
    HomeIcon,
    BoxCubeIcon,
    GlobeIcon,
    ListIcon,
    BarChartIcon,
    UserGroupIcon,
    SettingsIcon,
    FolderIcon,
    ChatIcon,
    FlagIcon,
    PlugInIcon,
} from "../../icons";
import { useSidebar } from "@/composables/useSidebar";
import { usePermissions } from "@/composables/usePermissions";

const { t } = useI18n();
const page = usePage();
const { isExpanded, isMobileOpen, isHovered, openSubmenu, isMobile } =
    useSidebar();
const { can } = usePermissions();

const passes = (permission) => !permission || can(permission);

const filterMenuItems = (items = []) =>
    items
        .map((item) => {
            if (item.subItems) {
                const subItems = filterMenuItems(item.subItems);
                return subItems.length
                    ? {
                          ...item,
                          subItems,
                      }
                    : null;
            }

            return passes(item.permission) ? item : null;
        })
        .filter(Boolean);

const filterMenuGroups = (groups = []) =>
    groups
        .map((group) => {
            const items = filterMenuItems(group.items);
            return items.length
                ? {
                      ...group,
                      items,
                  }
                : null;
        })
        .filter(Boolean);

const sidebarInlineStyle = computed(() => {
    const desktop = !isMobile.value;
    return {
        insetInlineStart: desktop ? "0" : isMobileOpen.value ? "0" : "-100%",
        transition: "inset-inline-start 300ms ease-in-out",
    };
});

const menuGroups = computed(() =>
    filterMenuGroups([
        {
            title: t("menu.menu"),
            items: [
                {
                    icon: HomeIcon,
                    name: t("menu.dashboard"),
                    path: "/",
                    permission: "dashboard.view",
                },

                // === إدارة المكاتب ===
                {
                    icon: BuildingIcon,
                    name: t("menu.offices"),
                    path: route("admin.offices.index"),
                    permission: "offices.view",
                },
                {
                    icon: FolderIcon,
                    name: t("properties.properties"),
                    path: route("admin.properties.index"),
                    permission: "properties.view",
                },

                // === الاشتراكات والمالية ===
                {
                    icon: BoxCubeIcon,
                    name: t("plans.plans"),
                    path: route("admin.plans.index"),
                    permission: "plans.view",
                },
                {
                    icon: BarChartIcon,
                    name: t("subscriptions.subscriptions"),
                    path: route("admin.subscriptions.index"),
                    permission: "subscriptions.view",
                },
                {
                    icon: ListIcon,
                    name: t("payments.payments"),
                    subItems: [
                        {
                            name: t("payments.pendingPayments"),
                            path: route("admin.payments.pending"),
                            permission: "payments.view",
                        },
                        {
                            name: t("payments.paymentHistory"),
                            path: route("admin.payments.index"),
                            permission: "payments.view",
                        },
                    ],
                },

                // === التسويق ===
                {
                    icon: BarChartIcon,
                    name: t("advertisements.advertisements"),
                    path: route("admin.advertisements.index"),
                    permission: "advertisements.view",
                },
                {
                    icon: BoxCubeIcon,
                    name: t("promotions.promotions"),
                    path: route("admin.promotions.index"),
                    permission: "promotions.view",
                },

                // === التواصل ===
                {
                    icon: ChatIcon,
                    name: t("reviews.reviews"),
                    path: route("admin.reviews.index"),
                    permission: "reviews.view",
                },
                {
                    icon: FlagIcon,
                    name: t("complaints.complaints"),
                    path: route("admin.complaints.index"),
                    permission: "complaints.view",
                },
                {
                    icon: ChatIcon,
                    name: t("conversations.conversations"),
                    path: route("admin.conversations.index"),
                    permission: "conversations.view",
                },

                // === الشات بوت ===
                {
                    icon: PlugInIcon,
                    name: "إعدادات الشات بوت",
                    path: route("admin.n8n-settings.index"),
                    permission: "n8n_settings.view",
                },

                // === الإعدادات ===
                {
                    icon: SettingsIcon,
                    name: t("menu.propertyManagement"),
                    subItems: [
                        {
                            name: t("propertyTypes.propertyTypes"),
                            path: route("admin.property-types.index"),
                            permission: "property-types.view",
                        },
                        {
                            name: t("offerTypes.offerTypes"),
                            path: route("admin.offer-types.index"),
                            permission: "offer-types.view",
                        },
                        {
                            name: t("currencies.currencies"),
                            path: route("admin.currencies.index"),
                            permission: "currencies.view",
                        },
                    ],
                },
                {
                    icon: GlobeIcon,
                    name: t("menu.locations"),
                    path: route("admin.locations.index"),
                    permission: "governorates.view",
                },

                // === المستخدمون والنظام ===
                {
                    icon: UserGroupIcon,
                    name: t("menu.users"),
                    subItems: [
                        {
                            name: "المستخدمون",
                            path: route("admin.users.index"),
                            permission: "users.view",
                        },
                        {
                            name: "الأدوار",
                            path: route("admin.roles.index"),
                            permission: "roles.view",
                        },
                        {
                            name: "الصلاحيات",
                            path: route("admin.permissions.index"),
                            permission: "permissions.view",
                        },
                    ],
                },
                {
                    icon: HistoryIcon,
                    name: t("menu.activityLogs"),
                    path: route("admin.activitylogs.index"),
                    permission: "activitylogs.view",
                },
                {
                    icon: UserCircleIcon,
                    name: t("menu.profile"),
                    path: "/profile",
                    permission: "profile.view",
                },
            ],
        },
    ]),
);

const isActive = (path) => page.url === path;

const toggleSubmenu = (groupIndex, itemIndex) => {
    const key = `${groupIndex}-${itemIndex}`;
    openSubmenu.value = openSubmenu.value === key ? null : key;
};

const isAnySubmenuRouteActive = computed(() => {
    return menuGroups.value.some((group) =>
        group.items.some(
            (item) =>
                item.subItems &&
                item.subItems.some((subItem) => isActive(subItem.path)),
        ),
    );
});

const isSubmenuOpen = (groupIndex, itemIndex) => {
    const key = `${groupIndex}-${itemIndex}`;
    return (
        openSubmenu.value === key ||
        (isAnySubmenuRouteActive.value &&
            menuGroups.value[groupIndex].items[itemIndex].subItems?.some(
                (subItem) => isActive(subItem.path),
            ))
    );
};

const startTransition = (el) => {
    el.style.height = "auto";
    const height = el.scrollHeight;
    el.style.height = "0px";
    el.offsetHeight; // force reflow
    el.style.height = height + "px";
};

const endTransition = (el) => {
    el.style.height = "";
};
</script>
