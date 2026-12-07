export type TabsParamList = {
  Dashboard: undefined;
  Attendance: undefined;
  Leave: undefined;
  Team: undefined;
  Approval: undefined;
  InternalTab: undefined;
  More: undefined;
  Profile: undefined;
};

export type InternalStackParamList = {
  InternalHome: undefined;
  Projects: undefined;
  ProjectDetail: { id: number };
  Kanban: undefined;
  Gantt: undefined;
  Activities: undefined;
  Contents: undefined;
};

export type MoreStackParamList = {
  MoreHome: undefined;
  AdminResource: { resource: string; title: string };
  Holiday: undefined;
  Report: undefined;
  ErpModules: undefined;
  ErpModuleHome: { moduleKey: string; title: string };
  ErpRecords: { moduleKey: string; pageKey: string; title: string };
  ErpRecordDetail: { moduleKey: string; pageKey: string; recordId: number; title: string };
  ErpGuide: undefined;
};
