<?php

namespace App\Providers;
use App\Models\InternalAttribute;
use App\Policies\InternalAttributePolicy;
use App\Models\ExternalAttribute;
use App\Policies\ExternalAttributePolicy;
use App\Models\IndustryAttribute;
use App\Policies\IndustryAttributePolicy;
use App\Models\AttributePost;
use App\Policies\AttributePostPolicy;
use App\Models\Agency;
use App\Policies\AgencyPolicy;
use App\Models\Appointment;
use App\Policies\AppointmentPolicy;
use App\Models\Bank;
use App\Policies\BankPolicy;
use App\Models\Banner;
use App\Policies\BannerPolicy;
use App\Models\Business;
use App\Policies\BusinessPolicy;
use App\Models\Category;
use App\Policies\CategoryPolicy;
use App\Models\CategoryPost;
use App\Policies\CategoryPostPolicy;
use App\Models\Comment;
use App\Policies\CommentPolicy;
use App\Models\CommentPost;
use App\Policies\CommentPostPolicy;
use App\Models\City;
use App\Policies\CityPolicy;
use App\Models\Company;
use App\Policies\CompanyPolicy;
use App\Models\Complex;
use App\Policies\ComplexPolicy;
use App\Models\Condition;
use App\Policies\ConditionPolicy;
use App\Models\Contact;
use App\Policies\ContactPolicy;
use App\Models\Contract;
use App\Policies\ContractPolicy;
use App\Models\Country;
use App\Policies\CountryPolicy;
use App\Models\Commission;
use App\Policies\CommissionPolicy;
use App\Models\Currency;
use App\Policies\CurrencyPolicy;
use App\Models\Entity;
use App\Policies\EntityPolicy;
use App\Models\Form;
use App\Policies\FormPolicy;
use App\Models\Format;
use App\Policies\FormatPolicy;
use App\Models\Gender;
use App\Policies\GenderPolicy;
use App\Models\Glossary;
use App\Policies\GlossaryPolicy;
use App\Models\Index;
use App\Policies\IndexPolicy;
use App\Models\Inspection;
use App\Policies\InspectionPolicy;
use App\Models\Invoice;
use App\Policies\InvoicePolicy;
use App\Models\InvoiceMeta;
use App\Policies\InvoiceMetaPolicy;
use App\Models\Lease;
use App\Policies\LeasePolicy;
use App\Models\Management;
use App\Policies\ManagementPolicy;
use App\Models\Message;
use App\Policies\MessagePolicy;
use App\Models\Meta;
use App\Policies\MetaPolicy;
use App\Models\Module;
use App\Policies\ModulePolicy;
use App\Models\Neighborhood;
use App\Policies\NeighborhoodPolicy;
use App\Models\Notification;
use App\Policies\NotificationPolicy;
use App\Models\Offer;
use App\Policies\OfferPolicy;
use App\Models\Permission;
use App\Policies\PermissionPolicy;
use App\Models\Post;
use App\Policies\PostPolicy;
use App\Models\Position;
use App\Policies\PositionPolicy;
use App\Models\Product;
use App\Policies\ProductPolicy;
use App\Models\Property;
use App\Policies\PropertyPolicy;
use App\Models\Publication;
use App\Policies\PublicationPolicy;
use App\Models\Role;
use App\Policies\RolePolicy;
use App\Models\Sale;
use App\Policies\SalePolicy;
use App\Models\Service;
use App\Policies\ServicePolicy;
use App\Models\SocialNetwork;
use App\Policies\SocialNetworkPolicy;
use App\Models\Speciality;
use App\Policies\SpecialityPolicy;
use App\Models\State;
use App\Policies\StatePolicy;
use App\Models\Status;
use App\Policies\StatusPolicy;
use App\Models\Stratum;
use App\Policies\StratumPolicy;
use App\Models\Suggestion;
use App\Policies\SuggestionPolicy;
use App\Models\Swap;
use App\Policies\SwapPolicy;
use App\Models\Tag;
use App\Policies\TagPolicy;
use App\Models\TagPost;
use App\Policies\TagPostPolicy;
use App\Models\TypeAgency;
use App\Policies\TypeAgencyPolicy;
use App\Models\TypeBanner;
use App\Policies\TypeBannerPolicy;
use App\Models\TypeArea;
use App\Policies\TypeAreaPolicy;
use App\Models\TypeAttribute;
use App\Policies\TypeAttributePolicy;
use App\Models\TypeAppointment;
use App\Policies\TypeAppointmentPolicy;
use App\Models\TypeCommission;
use App\Policies\TypeCommissionPolicy;
use App\Models\TypeCompany;
use App\Policies\TypeCompanyPolicy;
use App\Models\TypeComplex;
use App\Policies\TypeComplexPolicy;
use App\Models\TypeDirection;
use App\Policies\TypeDirectionPolicy;
use App\Models\TypeDocument;
use App\Policies\TypeDocumentPolicy;
use App\Models\TypeEntity;
use App\Policies\TypeEntityPolicy;
use App\Models\TypeForm;
use App\Policies\TypeFormPolicy;
use App\Models\TypeGlossary;
use App\Policies\TypeGlossaryPolicy;
use App\Models\TypeService;
use App\Policies\TypeServicePolicy;
use App\Models\TypePeriod;
use App\Policies\TypePeriodPolicy;
use App\Models\TypePeople;
use App\Policies\TypePeoplePolicy;
use App\Models\TypeProduct;
use App\Policies\TypeProductPolicy;
use App\Models\TypePublication;
use App\Policies\TypePublicationPolicy;
use App\Models\TypeNotification;
use App\Policies\TypeNotificationPolicy;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Models\Watermark;
use App\Policies\WatermarkPolicy;
use App\Models\Zone;
use App\Policies\ZonePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        InternalAttribute::class => InternalAttributePolicy::class,
        ExternalAttribute::class => ExternalAttributePolicy::class,
        IndustryAttribute::class => IndustryAttributePolicy::class,
        AttributePost::class => AttributePostPolicy::class,
        Agency::class => AgencyPolicy::class,
        Appointment::class => AppointmentPolicy::class,
        Banner::class => BannerPolicy::class,
        Bank::class => BankPolicy::class,
        Business::class => BusinessPolicy::class,
        Category::class => CategoryPolicy::class,
        CategoryPost::class => CategoryPostPolicy::class,
        City::class => CityPolicy::class,
        Comment::class => CommentPolicy::class,
        CommentPost::class => CommentPostPolicy::class,
        Commission::class => CommissionPolicy::class,
        Company::class => CompanyPolicy::class,
        Complex::class => ComplexPolicy::class,
        Condition::class => ConditionPolicy::class,
        Contact::class => ContactPolicy::class,
        Contract::class => ContractPolicy::class,
        Country::class => CountryPolicy::class,
        Currency::class => CurrencyPolicy::class,
        Entity::class => EntityPolicy::class,
        Form::class => FormPolicy::class,
        Format::class => FormatPolicy::class,
        Gender::class => GenderPolicy::class,
        Glossary::class => GlossaryPolicy::class,
        Index::class => IndexPolicy::class,
        Inspection::class => InspectionPolicy::class,
        Invoice::class => InvoicePolicy::class,
        InvoiceMeta::class => InvoiceMetaPolicy::class,
        Lease::class => LeasePolicy::class,
        Management::class => ManagementPolicy::class,
        Message::class => MessagePolicy::class,
        Meta::class => MetaPolicy::class,
        Module::class => ModulePolicy::class,
        Neighborhood::class => NeighborhoodPolicy::class,
        Notification::class => NotificationPolicy::class,
        Offer::class => OfferPolicy::class,
        Permission::class => PermissionPolicy::class,
        Post::class => PostPolicy::class,
        Position::class => PositionPolicy::class,
        Product::class => ProductPolicy::class,
        Property::class => PropertyPolicy::class,
        Publication::class => PublicationPolicy::class,
        Role::class => RolePolicy::class,
        Sale::class => SalePolicy::class,
        Service::class => ServicePolicy::class,
        SocialNetwork::class => SocialNetworkPolicy::class,
        Speciality::class => SpecialityPolicy::class,
        State::class => StatePolicy::class,
        Status::class => StatusPolicy::class,
        Stratum::class => StratumPolicy::class,
        Suggestion::class => SuggestionPolicy::class,
        Swap::class => SwapPolicy::class,
        Tag::class => TagPolicy::class,
        TagPost::class => TagPostPolicy::class,
        TypeAgency::class => TypeAgencyPolicy::class,
        TypeBanner::class => TypeBannerPolicy::class,
        TypeArea::class => TypeAreaPolicy::class,
        TypeAttribute::class => TypeAttributePolicy::class,
        TypeAppointment::class => TypeAppointmentPolicy::class,
        TypeCommission::class => TypeCommissionPolicy::class,
        TypeCompany::class => TypeCompanyPolicy::class,
        TypeComplex::class => TypeComplexPolicy::class,
        TypeDirection::class => TypeDirectionPolicy::class,
        TypeDocument::class => TypeDocumentPolicy::class,
        TypeEntity::class => TypeEntityPolicy::class,
        TypeForm::class => TypeFormPolicy::class,
        TypeGlossary::class => TypeGlossaryPolicy::class,
        TypeService::class => TypeServicePolicy::class,
        TypePeriod::class => TypePeriodPolicy::class,
        TypePeople::class => TypePeoplePolicy::class,
        TypeProduct::class => TypeProductPolicy::class,
        TypePublication::class => TypePublicationPolicy::class,
        TypeNotification::class => TypeNotificationPolicy::class,
        User::class => UserPolicy::class,
        Watermark::class => WatermarkPolicy::class,
        Zone::class => ZonePolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Matriz RBAC unificada: Administrador y Gerente tienen control total;
        // los demás roles (incluyendo el Modo Prueba de Rol) se evalúan coherentemente por módulo y acción.
        Gate::before(function (User $user, $ability, $arguments = []) {
            if (\App\Services\AccessMatrixService::isFullAccess($user)) {
                return true;
            }

            $target = $arguments[0] ?? null;
            if ($target !== null) {
                $moduleKey = \App\Services\AccessMatrixService::resolveModuleForModel($target);
                if ($moduleKey !== null) {
                    $ab = strtolower((string) $ability);
                    $action = 'view';
                    if (in_array($ab, ['delete', 'forcedelete', 'force_delete'], true)) {
                        $action = 'delete';
                    } elseif (in_array($ab, ['create', 'store'], true)) {
                        $action = 'create';
                    } elseif (in_array($ab, ['update', 'edit', 'restore', 'import', 'assign_role', 'assign_permission', 'assign_position', 'assign_speciality'], true)) {
                        $action = 'edit';
                    }
                    return \App\Services\AccessMatrixService::canPerformAction($user, $moduleKey, $action);
                }
            }

            return null;
        });
    }
}
