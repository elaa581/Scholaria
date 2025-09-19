import { createRouter, createWebHistory } from 'vue-router';
import StudentsIndex from './components/students/StudentsIndex.vue';
import StudentsCreate from './components/students/StudentsCreate.vue';
import StudentsEdit from './components/students/StudentsEdit.vue';

import TeachersIndex from "./components/teachers/Index.vue";
import TeachersCreate from "./components/teachers/Create.vue";
import TeachersEdit from "./components/teachers/Edit.vue";

import ClassesIndex from "./components/classes/Index.vue";
import ClassesCreate from "./components/classes/Create.vue";
import ClassesEdit from './components/classes/Edit.vue';

import UserProfile from './components/profile/UserProfile.vue';
import UpdateProfile from './components/profile/updateProfile.vue';

import Dashboard from "./components/dashboard/Dashboard.vue";

const routes = [

  {path: "/dashboard", component: Dashboard,name: "dashboard", },

  // Students
  { path: "/students", component: StudentsIndex, name: "students.index" },
  { path: "/students/create", component: StudentsCreate, name: "students.create" },
  { path: "/students/edit/:id", component: StudentsEdit, name: "students.edit", props: true },

  // Teachers
  { path: "/teachers", component: TeachersIndex, name: "teachers.index" },
  { path: "/teachers/create", component: TeachersCreate, name: "teachers.create" },
  { path: "/teachers/:id/edit", component: TeachersEdit, name: "teachers.edit", props: true },

  // Classes
  { path: "/classes", component: ClassesIndex, name: "classes.index" },
  { path: "/classes/create", component: ClassesCreate, name: "classes.create" },
  { path: "/classes/edit/:id", component: ClassesEdit, name: "classes.edit", props: true },

  // Profile
  { path: "/profile", component: UserProfile, name: "profile.view" },
  { path: "/profile/edit", component: UpdateProfile, name: "profile.update" },
  {
  path: "/home",
  redirect: "/dashboard"
}
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

export default router;

