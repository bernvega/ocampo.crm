export const ModalRegistry = {
    AddCommentToAccountModal: {
        url: (params) => `/accounts/${params.bucket}/${params.account}/add-comment-modal`,
        controller: () => import('./AddCommentModalController.js')
    },
    AddTelephoneToAccountModal: {
        url: (params) => `/accounts/${params.bucket}/${params.account}/add-telephone-modal`,
        controller: () => import('./AddTelephoneModalController.js')
    },
    AddEmailToAccountModal: {
        url: (params) => `/accounts/${params.bucket}/${params.account}/add-email-modal`,
        controller: () => import('./AddEmailModalController.js')
    },    
    UserBucketRelationController: {
        url: (params) => `/users/${params.bucket}/${params.user}/user-bucket-relation-modal`,
        controller: () => import('./UserBucketRelationController.js')
    },    
    EmployeeUserRelationController: {
        url: (params) => `/employees/${params.employee}/employee-user-relation-modal`,
        controller: () => import('./EmployeeUserRelationController.js')
    },    
    UserEmployeeRelationController: {
        url: (params) => `/users/${params.user}/user-employee-relation-modal`,
        controller: () => import('./UserEmployeeRelationController.js')
    },    
};