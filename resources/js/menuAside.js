import {
    mdiAccountCircle,
    mdiMonitor,
    mdiBullhorn,
    mdiDomain,
    mdiShieldCrown,
    mdiViewList,
    mdiViewModule,
    mdiLockCheckOutline,
    mdiAccountSupervisor,
    mdiAccount,
    mdiBook,
    mdiShieldLock,
    mdiFileDocumentCheck,
    mdiAccountGroup,
    mdiFire,
} from "@mdi/js";

export default [
    {
        route: "dashboard",
        icon: mdiMonitor,
        label: "Inicio",
        to: "/dashboard",
    },
    {
        route: "profile.edit",
        label: "Perfil",
        icon: mdiAccountCircle,
    },
    {
        label: "Seguridad",
        icon: mdiShieldLock,
        role: "Admin",
        permission: "menu.seguridad",
        menu: [
            {
                label: "Modulos",
                route: "module.index",
                icon: mdiViewModule,
                permission: "module.index",
            },
            {
                label: "Permisos",
                route: "permission.index",
                icon: mdiLockCheckOutline,
                permission: "permission.index",
            },
            {
                label: "Roles",
                route: "role.index",
                icon: mdiAccountSupervisor,
                permission: "role.index",
            },
            {
                label: "Usuarios",
                route: "user.index",
                icon: mdiAccount,
                permission: "user.index",
            },
        ],
    },
    {
        isDivider: true,
    },
    {
        label: "Tipos de incidencias",
        route: "incidentType.index",
        icon: mdiViewList,
        permission: "incidentType.index",
    },
    {
        label: "Incidencias",
        route: "incident.index",
        icon: mdiFire,
        permission: "incident.index",
    },

    // ====== 📰 NUEVA SECCIÓN: NOTICIAS ======
    {
        label: "Noticias",
        icon: mdiBullhorn, // o mdiFileDocumentCheck si prefieres
        permission: "news.index", // puedes ajustarlo según tu sistema de permisos
        menu: [
            {
                label: "Listado de Noticias",
                route: "news.index",
                icon: mdiViewList,
                permission: "news.index",
            },
            {
                label: "Crear Noticia",
                route: "news.create",
                icon: mdiFileDocumentCheck,
                permission: "news.create",
            },
        ],
    },
];
