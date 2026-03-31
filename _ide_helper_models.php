<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace Tech\Atm\Office\Model{
/**
 * @property string $id
 * @property string $code
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $type
 * @property-read \Tech\Atm\Office\Model\AttributeTranslation|null $tod
 * @property-read \Tech\Atm\Office\Model\AttributeTranslation|null $translation
 * @property-read \Tech\Atm\Office\Model\AttributeTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Atm\Office\Model\AttributeTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attribute whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperAttribute {}
}

namespace Tech\Atm\Office\Model{
/**
 * @property int $id
 * @property string $name
 * @property string $attribute_id
 * @property string $locale
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeTranslation whereAttributeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeTranslation whereName($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperAttributeTranslation {}
}

namespace Tech\Atm\Office\Model{
/**
 * @property string $id
 * @property string $attribute_id
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property array<array-key, mixed>|null $options
 * @property-read \Tech\Atm\Office\Model\Attribute $attribute
 * @property-read \Tech\Atm\Office\Model\AttributeValueTranslation|null $tod
 * @property-read \Tech\Atm\Office\Model\AttributeValueTranslation|null $translation
 * @property-read \Tech\Atm\Office\Model\AttributeValueTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Atm\Office\Model\AttributeValueTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue whereAttributeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue whereOptions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValue whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperAttributeValue {}
}

namespace Tech\Atm\Office\Model{
/**
 * @property int $id
 * @property string $name
 * @property string $attribute_value_id
 * @property string $locale
 * @property-read \Tech\Atm\Office\Model\AttributeValue $attributeValue
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValueTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValueTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValueTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValueTranslation whereAttributeValueId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValueTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValueTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AttributeValueTranslation whereName($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperAttributeValueTranslation {}
}

namespace Tech\Atm\Office\Model{
/**
 * @property string $id
 * @property string $name
 * @property int $type
 * @property array<array-key, mixed>|null $request
 * @property array<array-key, mixed>|null $mapping
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import whereMapping($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import whereRequest($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Import whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperImport {}
}

namespace Tech\Atm\Office\Model{
/**
 * @property string $id
 * @property string $ext_id
 * @property string $name
 * @property string|null $description
 * @property int $type
 * @property string $address
 * @property float $lat
 * @property float $lon
 * @property string $locale
 * @property string|null $hash
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $timezone
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Atm\Office\Model\AttributeValue> $attribute_values
 * @property-read int|null $attribute_values_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Atm\Office\Model\LocationSchedule> $schedules
 * @property-read int|null $schedules_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Atm\Office\Model\SegmentTime> $segment_times
 * @property-read int|null $segment_times_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location entityFilter(\Tech\MainKernel\Filters\FilterInterface $filter)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereExtId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereHash($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereLon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereTimezone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperLocation {}
}

namespace Tech\Atm\Office\Model{
/**
 * @property string $id
 * @property string $raw_schedule
 * @property string $hash
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Atm\Office\Model\Location> $locations
 * @property-read int|null $locations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Atm\Office\Model\LocationScheduleItem> $schedule_items
 * @property-read int|null $schedule_items_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule whereHash($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule whereRawSchedule($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationSchedule whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperLocationSchedule {}
}

namespace Tech\Atm\Office\Model{
/**
 * @property int $id
 * @property string $location_schedule_id
 * @property string $location_schedule_label_id
 * @property string $segment_time_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Atm\Office\Model\LocationScheduleLabel $location_schedule_label
 * @property-read \Tech\Atm\Office\Model\SegmentTime $segment_time
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem whereLocationScheduleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem whereLocationScheduleLabelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem whereSegmentTimeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleItem whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperLocationScheduleItem {}
}

namespace Tech\Atm\Office\Model{
/**
 * @property string $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Atm\Office\Model\LocationScheduleLabelTranslation|null $tod
 * @property-read \Tech\Atm\Office\Model\LocationScheduleLabelTranslation|null $translation
 * @property-read \Tech\Atm\Office\Model\LocationScheduleLabelTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Atm\Office\Model\LocationScheduleLabelTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabel defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabel filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabel filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabel filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabel query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabel whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperLocationScheduleLabel {}
}

namespace Tech\Atm\Office\Model{
/**
 * @property int $id
 * @property string $name
 * @property string $location_schedule_label_id
 * @property string $locale
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabelTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabelTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabelTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabelTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabelTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabelTranslation whereLocationScheduleLabelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LocationScheduleLabelTranslation whereName($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperLocationScheduleLabelTranslation {}
}

namespace Tech\Atm\Office\Model{
/**
 * @property string $id
 * @property int $day
 * @property string $start
 * @property string $end
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime whereDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime whereEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime whereStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SegmentTime whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperSegmentTime {}
}

namespace Tech\Auth\Platform\Models{
/**
 * @property string $id
 * @property string $name
 * @property string $external_id
 * @property int|null $source
 * @property int|null $role_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Orchid\Platform\Models\Role|null $role
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole whereExternalId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole whereSource($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExternalRole whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperExternalRole {}
}

namespace Tech\Auth\Platform\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property array<array-key, mixed>|null $permissions
 * @property string|null $guid
 * @property string|null $domain
 * @property string|null $keycloak_id
 * @property-read \LdapRecord\Models\Model|null $ldap
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Orchid\Platform\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User averageByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User byAccess(string $permitWithoutWildcard)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User byAnyAccess($permitsWithoutWildcard)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User countByDays($startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User countForGroup(string $groupColumn)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User maxByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User minByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User sumByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User valuesByDays(string $value, $startDate = null, $stopDate = null, string $dateColumn = 'created_at')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDomain($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereGuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereKeycloakId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePermissions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperUser {}
}

namespace Tech\Exchange\Rates\Model{
/**
 * @property int $id
 * @property string $external_id
 * @property string $currency_debit
 * @property string $currency_credit
 * @property string $rate_type
 * @property float $buy_rate
 * @property float $sell_rate
 * @property string|null $branches
 * @property string|null $date_from
 * @property string|null $date_to
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $unit
 * @property bool $active
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate entityFilter(\Tech\MainKernel\Filters\FilterInterface $filter)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereBranches($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereBuyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereCurrencyCredit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereCurrencyDebit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereDateFrom($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereDateTo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereExternalId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereRateType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereSellRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurrencyRate whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperCurrencyRate {}
}

namespace Tech\History\Model{
/**
 * @property string $id
 * @property string $locale
 * @property string $hash
 * @property string $type
 * @property string $historyable_type
 * @property string $historyable_id
 * @property array<array-key, mixed>|null $data
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Auth\Platform\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereHash($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereHistoryableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereHistoryableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereUserId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperHistory {}
}

namespace Tech\Icons\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property int $sort
 * @property int|null $icon_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Orchid\Attachment\Models\Attachment|null $icon
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon whereIconId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icon whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperIcon {}
}

namespace Tech\Monitor\Model{
/**
 * @property int $id
 * @property string $uuid
 * @property string $connection
 * @property string $queue
 * @property array<array-key, mixed> $payload
 * @property string $exception
 * @property \Illuminate\Support\Carbon $failed_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob whereConnection($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob whereException($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob whereFailedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob wherePayload($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob whereQueue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FailedJob whereUuid($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperFailedJob {}
}

namespace Tech\Monitor\Model{
/**
 * @property int $id
 * @property string $queue
 * @property string $payload
 * @property int $attempts
 * @property int|null $reserved_at
 * @property int $available_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property string|null $dc
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job whereAttempts($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job whereAvailableAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job whereDc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job wherePayload($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job whereQueue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Job whereReservedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperJob {}
}

namespace Tech\Monitor\Model{
/**
 * @property int $id
 * @property string $name
 * @property string $dc
 * @property int $state
 * @property string|null $info
 * @property string|null $error_info
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess whereDc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess whereErrorInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess whereInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess whereState($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReportProcess whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperReportProcess {}
}

namespace Tech\Monitor\Model{
/**
 * @property int $id
 * @property string $dc
 * @property string $name
 * @property string $slug
 * @property int|null $status
 * @property string|null $output
 * @property string|null $executed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand whereDc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand whereExecutedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand whereOutput($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServerCommand whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperServerCommand {}
}

namespace Tech\Page\Builder\Model{
/**
 * @property string $menu_type_id
 * @property string $page_section_builder_id
 * @property int $position
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTypePageSectionBuilder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTypePageSectionBuilder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTypePageSectionBuilder query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTypePageSectionBuilder whereMenuTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTypePageSectionBuilder wherePageSectionBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTypePageSectionBuilder wherePosition($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperMenuTypePageSectionBuilder {}
}

namespace Tech\Page\Builder\Model\Menu{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property string|null $url
 * @property string $menu_type_id
 * @property int $_lft
 * @property int $_rgt
 * @property string|null $parent_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $page_builder_id
 * @property string|null $icon
 * @property int|null $cnt_columns
 * @property int $in_column
 * @property bool|null $is_bold
 * @property bool|null $is_link
 * @property bool $target_blank
 * @property-read \My\Module\Nestedset\Collection<int, Menu> $children
 * @property-read int|null $children_count
 * @property-read \Tech\Icons\Models\Icon|null $item_icon
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageBuilder|null $pageBuilder
 * @property-read Menu|null $parent
 * @property-read \Tech\Page\Builder\Model\Menu\MenuTranslation|null $tod
 * @property-read \Tech\Page\Builder\Model\Menu\MenuTranslation|null $translation
 * @property-read \Tech\Page\Builder\Model\Menu\MenuTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\Menu\MenuTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \My\Module\Nestedset\Collection<int, static> all($columns = ['*'])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu ancestorsAndSelf($id, array $columns = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu ancestorsOf($id, array $columns = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu applyNestedSetScope(?string $table = null)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu countErrors()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu d()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu defaultOrder(string $dir = 'asc')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu defaultSort(string $column, string $direction = 'asc')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu descendantsAndSelf($id, array $columns = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu descendantsOf(bool $id, array $columns = [], bool $andSelf = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu filtersApply(iterable $filters = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu filtersApplySelection($class)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu fixSubtree($root)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu fixTree($root = null)
 * @method static \My\Module\Nestedset\Collection<int, static> get($columns = ['*'])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu getNodeData(bool $id, bool $required = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu getPlainNodeData(bool $id, bool $required = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu getTotalErrors()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu hasChildren()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu hasParent()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu isBroken()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu leaves(array $columns = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu makeGap(int $cut, int $height)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu moveNode(int $key, int $position)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu newModelQuery()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu newQuery()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu orWhereAncestorOf(bool $id, bool $andSelf = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu orWhereDescendantOf($id)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu orWhereNodeBetween($values)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu orWhereNotDescendantOf($id)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu query()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu rebuildSubtree(bool $root, array $data, bool $delete = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu rebuildTree(array $data, bool $delete = false, bool $root = null)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu reversed()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu root(array $columns = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereActive($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereAncestorOf(bool $id, bool $andSelf = false, bool $boolean = 'and')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereAncestorOrSelf($id)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereCntColumns($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereCreatedAt($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereDescendantOf(string $id, string $boolean = 'and', string $not = false, string $andSelf = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereDescendantOrSelf(string $id, string $boolean = 'and', string $not = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereIcon($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereId($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereInColumn($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereIsAfter(string $id, string $boolean = 'and')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereIsBefore(string $id, string $boolean = 'and')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereIsBold($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereIsLeaf()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereIsLink($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereIsRoot()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereLft($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereMenuTypeId($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereNodeBetween($values, $boolean = 'and', $not = false, $query = null)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereNotDescendantOf($id)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu wherePageBuilderId($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereParentId($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereRgt($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereSort($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereTargetBlank($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereUpdatedAt($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu whereUrl($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu withDepth(string $as = 'depth')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|Menu withoutRoot()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperMenu {}
}

namespace Tech\Page\Builder\Model\Menu{
/**
 * @property int $id
 * @property string $title
 * @property string $locale
 * @property string $menu_id
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTranslation whereMenuId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperMenuTranslation {}
}

namespace Tech\Page\Builder\Model\Menu{
/**
 * @property string $id
 * @property string $title
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property bool $enable_icons
 * @property bool $enable_cnt_columns
 * @property-read \My\Module\Nestedset\Collection<int, \Tech\Page\Builder\Model\Menu\Menu> $menu_items
 * @property-read int|null $menu_items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder> $page_builders
 * @property-read int|null $page_builders_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType whereEnableCntColumns($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType whereEnableIcons($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuType whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperMenuType {}
}

namespace Tech\Page\Builder\Model\PageBuilders{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property string|null $url_pattern
 * @property bool $search_index
 * @property string $site_section_type_id
 * @property int $_lft
 * @property int $_rgt
 * @property string|null $parent_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $route_name
 * @property bool $is_draft_version
 * @property string|null $copy_id
 * @property array<array-key, mixed>|null $hide_through
 * @property bool $hide_navigation
 * @property bool $hide_from_search
 * @property array<array-key, mixed>|null $version_data
 * @property-read \My\Module\Nestedset\Collection<int, PageBuilder> $children
 * @property-read int|null $children_count
 * @property-read PageBuilder|null $parent
 * @property-read PageBuilder|null $parentPage
 * @property-read \Tech\Page\Builder\Model\PublishSchedule\PublishSchedule|null $publishSchedule
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\PageBuilders\PageBuilderScript> $scripts
 * @property-read int|null $scripts_count
 * @property-read \Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionType $sectionType
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder> $sections
 * @property-read int|null $sections_count
 * @property-read \Tech\Page\Builder\Model\SeoSettings\SeoSetting|null $seoSetting
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageBuilderTranslation|null $tod
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageBuilderTranslation|null $translation
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageBuilderTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\PageBuilders\PageBuilderTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \My\Module\Nestedset\Collection<int, static> all($columns = ['*'])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder ancestorsAndSelf($id, array $columns = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder ancestorsOf($id, array $columns = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder applyNestedSetScope(?string $table = null)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder countErrors()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder d()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder defaultOrder(string $dir = 'asc')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder defaultSort(string $column, string $direction = 'asc')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder descendantsAndSelf($id, array $columns = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder descendantsOf(bool $id, array $columns = [], bool $andSelf = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder filtersApply(iterable $filters = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder filtersApplySelection($class)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder fixSubtree($root)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder fixTree($root = null)
 * @method static \My\Module\Nestedset\Collection<int, static> get($columns = ['*'])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder getNodeData(bool $id, bool $required = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder getPlainNodeData(bool $id, bool $required = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder getTotalErrors()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder hasChildren()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder hasParent()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder isBroken()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder isNotVersion()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder leaves(array $columns = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder makeGap(int $cut, int $height)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder moveNode(int $key, int $position)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder newModelQuery()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder newQuery()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder ofVersion(string $parentCopyId)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder orWhereAncestorOf(bool $id, bool $andSelf = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder orWhereDescendantOf($id)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder orWhereNodeBetween($values)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder orWhereNotDescendantOf($id)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder query()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder rebuildSubtree(bool $root, array $data, bool $delete = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder rebuildTree(array $data, bool $delete = false, bool $root = null)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder reversed()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder root(array $columns = [])
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder version(string $id)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereActive($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereAncestorOf(bool $id, bool $andSelf = false, bool $boolean = 'and')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereAncestorOrSelf($id)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereCopyId($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereCreatedAt($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereDescendantOf(string $id, string $boolean = 'and', string $not = false, string $andSelf = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereDescendantOrSelf(string $id, string $boolean = 'and', string $not = false)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereHideFromSearch($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereHideNavigation($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereHideThrough($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereId($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereIsAfter(string $id, string $boolean = 'and')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereIsBefore(string $id, string $boolean = 'and')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereIsDraftVersion($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereIsLeaf()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereIsRoot()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereLft($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereNodeBetween($values, $boolean = 'and', $not = false, $query = null)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereNotDescendantOf($id)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereParentId($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereRgt($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereRouteName($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereSearchIndex($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereSiteSectionTypeId($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereSort($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereUpdatedAt($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereUrlPattern($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder whereVersionData($value)
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder withDepth(string $as = 'depth')
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder withSearchAdditionalRelations()
 * @method static \My\Module\Nestedset\QueryBuilder<static>|PageBuilder withoutRoot()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperPageBuilder {}
}

namespace Tech\Page\Builder\Model\PageBuilders{
/**
 * @property string $id
 * @property string $title
 * @property string|null $page_builder_id
 * @property bool $is_src
 * @property string|null $content
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read PageBuilder|null $page
 * @method static Builder<static>|PageBuilderScript newModelQuery()
 * @method static Builder<static>|PageBuilderScript newQuery()
 * @method static Builder<static>|PageBuilderScript query()
 * @method static Builder<static>|PageBuilderScript whereContent($value)
 * @method static Builder<static>|PageBuilderScript whereCreatedAt($value)
 * @method static Builder<static>|PageBuilderScript whereId($value)
 * @method static Builder<static>|PageBuilderScript whereIsSrc($value)
 * @method static Builder<static>|PageBuilderScript wherePageBuilderId($value)
 * @method static Builder<static>|PageBuilderScript whereTitle($value)
 * @method static Builder<static>|PageBuilderScript whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperPageBuilderScript {}
}

namespace Tech\Page\Builder\Model\PageBuilders{
/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string $page_builder_id
 * @property string $locale
 * @property string|null $navigation_name
 * @property string|null $admin_title
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageBuilderTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageBuilderTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageBuilderTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageBuilderTranslation whereAdminTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageBuilderTranslation whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageBuilderTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageBuilderTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageBuilderTranslation whereNavigationName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageBuilderTranslation wherePageBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageBuilderTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperPageBuilderTranslation {}
}

namespace Tech\Page\Builder\Model\PageBuilders{
/**
 * @property string $id
 * @property int $sort
 * @property string $type
 * @property bool $active
 * @property bool|null $is_header
 * @property bool $search_index
 * @property string $page_builder_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property bool $through
 * @property string|null $template
 * @property bool $is_gradient
 * @property-read \Tech\Various\Content\Models\ShortCode\PageSectionBuilderShortCode|\Tech\Various\Content\Models\Banners\PageSectionBuilderBanner|null $pivot
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Banners\Banner> $banners
 * @property-read int|null $banners_count
 * @property-read string $full_title
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\Menu\MenuType> $menu_types
 * @property-read int|null $menu_types_count
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageBuilder $page
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Partner\Partner> $partners
 * @property-read int|null $partners_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\MenuTypePageSectionBuilder> $pivot_menu_types
 * @property-read int|null $pivot_menu_types_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Programs\Program> $programs
 * @property-read int|null $programs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\ShortCode\ShortCode> $short_codes
 * @property-read int|null $short_codes_count
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilderTranslation|null $tod
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilderTranslation|null $translation
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilderTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilderTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereIsGradient($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereIsHeader($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder wherePageBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereSearchIndex($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereTemplate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereThrough($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilder whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperPageSectionBuilder {}
}

namespace Tech\Page\Builder\Model\PageBuilders{
/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property array<array-key, mixed>|null $settings
 * @property array<array-key, mixed>|null $data
 * @property string $locale
 * @property string $section_id
 * @property-read string $admin_title_or_default
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder $section
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderTranslation whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderTranslation whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderTranslation whereSectionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderTranslation whereSettings($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperPageSectionBuilderTranslation {}
}

namespace Tech\Page\Builder\Model\PublishSchedule{
/**
 * @property string $id
 * @property bool $active
 * @property string|null $publish_date
 * @property string $start_date
 * @property string $status
 * @property string $author
 * @property string $model_type
 * @property string $model_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $model
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule whereAuthor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule whereModelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule whereModelType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule wherePublishDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PublishSchedule whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPublishSchedule {}
}

namespace Tech\Page\Builder\Model\SeoSettings{
/**
 * @property int $id
 * @property string|null $page_title
 * @property bool $noindex
 * @property bool $nofollow
 * @property array<array-key, mixed>|null $canonical_alternate
 * @property array<array-key, mixed>|null $meta_data
 * @property array<array-key, mixed>|null $og_data
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property bool $redirect
 * @property string|null $redirect_page_builder_id
 * @property string $model_type
 * @property string $model_id
 * @property bool $hide_from_sitemap
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $model
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageBuilder|null $redirectPageBuilder
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereCanonicalAlternate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereHideFromSitemap($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereMetaData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereModelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereModelType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereNofollow($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereNoindex($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereOgData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting wherePageTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereRedirect($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereRedirectPageBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SeoSetting whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperSeoSetting {}
}

namespace Tech\Page\Builder\Model\Settings{
/**
 * @property string $id
 * @property string $code
 * @property int $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Page\Builder\Model\Settings\SettingTranslation|null $tod
 * @property-read \Tech\Page\Builder\Model\Settings\SettingTranslation|null $translation
 * @property-read \Tech\Page\Builder\Model\Settings\SettingTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\Settings\SettingTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperSetting {}
}

namespace Tech\Page\Builder\Model\Settings{
/**
 * @property int $id
 * @property array<array-key, mixed>|null $value
 * @property string $setting_id
 * @property string $locale
 * @property-read string $admin_title_or_default
 * @property-read \Tech\Page\Builder\Model\Settings\Setting $setting
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SettingTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SettingTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SettingTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SettingTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SettingTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SettingTranslation whereSettingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SettingTranslation whereValue($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperSettingTranslation {}
}

namespace Tech\Page\Builder\Model\SiteDictionaries{
/**
 * @property Collection<SiteDictionaryTranslation>|mixed $translations_group
 * @property string $id
 * @property string $code
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Page\Builder\Model\SiteDictionaries\SiteDictionaryTranslation|null $tod
 * @property-read \Tech\Page\Builder\Model\SiteDictionaries\SiteDictionaryTranslation|null $translation
 * @property-read \Tech\Page\Builder\Model\SiteDictionaries\SiteDictionaryTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\SiteDictionaries\SiteDictionaryTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionary whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperSiteDictionary {}
}

namespace Tech\Page\Builder\Model\SiteDictionaries{
/**
 * @property int $id
 * @property string|null $text
 * @property string $locale
 * @property string $site_dictionary_id
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionaryTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionaryTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionaryTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionaryTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionaryTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionaryTranslation whereSiteDictionaryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteDictionaryTranslation whereText($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperSiteDictionaryTranslation {}
}

namespace Tech\Page\Builder\Model\SiteSectionTypes{
/**
 * @property string $id
 * @property string $code
 * @property bool $active
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionTypeTranslation|null $tod
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageBuilder|null $top_page
 * @property-read \Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionTypeTranslation|null $translation
 * @property-read \Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionTypeTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionTypeTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionType whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperSiteSectionType {}
}

namespace Tech\Page\Builder\Model\SiteSectionTypes{
/**
 * @property int $id
 * @property string $title
 * @property string $site_section_type_id
 * @property string $locale
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionTypeTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionTypeTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionTypeTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionTypeTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionTypeTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionTypeTranslation whereSiteSectionTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SiteSectionTypeTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperSiteSectionTypeTranslation {}
}

namespace Tech\Page\Builder\Model\WarningInfo{
/**
 * @property string $id
 * @property bool $active
 * @property array<array-key, mixed>|null $locales
 * @property array<array-key, mixed>|null $site_section_types
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Page\Builder\Model\WarningInfo\WarningInfoTranslation|null $tod
 * @property-read \Tech\Page\Builder\Model\WarningInfo\WarningInfoTranslation|null $translation
 * @property-read \Tech\Page\Builder\Model\WarningInfo\WarningInfoTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\WarningInfo\WarningInfoTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo entityFilter(\Tech\MainKernel\Filters\FilterInterface $filter)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo whereLocales($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo whereSiteSectionTypes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfo whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperWarningInfo {}
}

namespace Tech\Page\Builder\Model\WarningInfo{
/**
 * @property int $id
 * @property string $text
 * @property array<array-key, mixed>|null $button
 * @property string $locale
 * @property string $warning_info_id
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfoTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfoTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfoTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfoTranslation whereButton($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfoTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfoTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfoTranslation whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WarningInfoTranslation whereWarningInfoId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperWarningInfoTranslation {}
}

namespace Tech\Various\Content\Models\Banners{
/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string $banner_id
 * @property string $locale
 * @property string|null $button_link
 * @property string|null $button_caption
 * @property string|null $tab_title
 * @property \Illuminate\Support\Collection|null $bullets
 * @property string|null $footnote_description
 * @property bool $description_position_top
 * @property bool $button_target_blank
 * @property string|null $admin_title
 * @property array<array-key, mixed>|null $data
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereAdminTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereBannerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereBullets($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereButtonCaption($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereButtonLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereButtonTargetBlank($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereDescriptionPositionTop($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereFootnoteDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereTabTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BannerTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperBannerTranslation {}
}

namespace Tech\Various\Content\Models\Banners{
/**
 * @property int $id
 * @property string $page_section_builder_id
 * @property string $banner_id
 * @property int $sort
 * @property string|null $template
 * @property-read \Tech\Various\Content\Models\Banners\Banner $banner
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner whereBannerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner wherePageSectionBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBanner whereTemplate($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperPageSectionBuilderBanner {}
}

namespace Tech\Various\Content\Models\Benefits{
/**
 * @property string $id
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Various\Content\Models\Benefits\BenefitTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Benefits\BenefitTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Benefits\BenefitTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Benefits\BenefitTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Benefit whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBenefit {}
}

namespace Tech\Various\Content\Models\Benefits{
/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property array<array-key, mixed>|null $benefits
 * @property string $benefit_id
 * @property string $locale
 * @property string|null $link
 * @property string|null $link_caption
 * @property bool|null $link_as_button
 * @property string|null $title_class
 * @property bool|null $description_has_wrap
 * @property string|null $benefits_template
 * @property bool|null $with_title
 * @property bool|null $benefits_after_text
 * @property array<array-key, mixed>|null $content
 * @property string|null $admin_title
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereAdminTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereBenefitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereBenefits($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereBenefitsAfterText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereBenefitsTemplate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereDescriptionHasWrap($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereLinkAsButton($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereLinkCaption($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereTitleClass($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BenefitTranslation whereWithTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBenefitTranslation {}
}

namespace Tech\Various\Content\Models\Benefits{
/**
 * @property int $id
 * @property string $information_item_id
 * @property string $benefit_id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBenefit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBenefit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBenefit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBenefit whereBenefitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBenefit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBenefit whereInformationItemId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationItemBenefit {}
}

namespace Tech\Various\Content\Models\Benefits{
/**
 * @property int $id
 * @property string $page_section_builder_id
 * @property string $benefit_id
 * @property-read \Tech\Various\Content\Models\Benefits\Benefit $benefit
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBenefit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBenefit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBenefit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBenefit whereBenefitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBenefit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderBenefit wherePageSectionBuilderId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPageSectionBuilderBenefit {}
}

namespace Tech\Various\Content\Models\Cards{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property string $page_section_builder_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Various\Content\Models\Cards\CardTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Cards\CardTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Cards\CardTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Cards\CardTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card wherePageSectionBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Card whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperCard {}
}

namespace Tech\Various\Content\Models\Cards{
/**
 * @property int $id
 * @property string $title
 * @property string $card_id
 * @property string $locale
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardTranslation whereCardId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardTranslation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardTranslation whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardTranslation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperCardTranslation {}
}

namespace Tech\Various\Content\Models\Coins{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Various\Content\Models\Coins\CoinTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Coins\CoinTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Coins\CoinTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Coins\CoinTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coin whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCoin {}
}

namespace Tech\Various\Content\Models\Coins{
/**
 * @property int $id
 * @property string $title
 * @property string $content
 * @property string $coin_id
 * @property string $locale
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CoinTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CoinTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CoinTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CoinTranslation whereCoinId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CoinTranslation whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CoinTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CoinTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CoinTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCoinTranslation {}
}

namespace Tech\Various\Content\Models{
/**
 * @method \Illuminate\Database\Eloquent\Builder|ContentChange forUser($userId)
 * @method \Illuminate\Database\Eloquent\Builder|ContentChange processed()
 * @method \Illuminate\Database\Eloquent\Builder|ContentChange unprocessed()
 * @property int $id
 * @property int|null $user_id
 * @property string $model_class
 * @property string $model_id
 * @property string $slug
 * @property string $action
 * @property \Illuminate\Support\Carbon|null $processed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Auth\Platform\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange whereModelClass($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange whereModelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange whereProcessedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentChange whereUserId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperContentChange {}
}

namespace Tech\Various\Content\Models\Documents{
/**
 * @property string $id
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property bool $hide_from_search
 * @property string|null $legacy_url
 * @property-read \Tech\Page\Builder\Model\PublishSchedule\PublishSchedule|null $publishSchedule
 * @property-read \Tech\Various\Content\Models\Documents\DocumentTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Documents\DocumentTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Documents\DocumentTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Documents\DocumentTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereHideFromSearch($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereLegacyUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document withSearchAdditionalRelations()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperDocument {}
}

namespace Tech\Various\Content\Models\Documents{
/**
 * @property Collection|Attachment $attachments
 * @property int $id
 * @property string $title
 * @property string $document_id
 * @property string $locale
 * @property string|null $admin_title
 * @property-read \Tech\Various\Content\Models\Documents\Document $document
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentTranslation whereAdminTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentTranslation whereDocumentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DocumentTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperDocumentTranslation {}
}

namespace Tech\Various\Content\Models\Documents{
/**
 * @property int $id
 * @property string $page_section_builder_id
 * @property string $document_id
 * @property int $sort
 * @property-read \Tech\Various\Content\Models\Documents\Document $document
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder|null $page_section
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument whereDocumentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument wherePageSectionBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderDocument whereSort($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperPageSectionBuilderDocument {}
}

namespace Tech\Various\Content\Models\Faq{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property string $faq_group_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Documents\Document> $documents
 * @property-read int|null $documents_count
 * @property-read \Tech\Various\Content\Models\Faq\FaqGroup $group
 * @property-read \Tech\Various\Content\Models\Faq\FaqTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Faq\FaqTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Faq\FaqTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Faq\FaqTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq entityFilter(\Tech\MainKernel\Filters\FilterInterface $filter)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq whereFaqGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Faq whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperFaq {}
}

namespace Tech\Various\Content\Models\Faq{
/**
 * @property int $id
 * @property string $faq_id
 * @property string $document_id
 * @property int $sort
 * @property-read \Tech\Various\Content\Models\Documents\Document $document
 * @property-read \Tech\Various\Content\Models\Faq\Faq $faq
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument whereDocumentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument whereFaqId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqDocument whereSort($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperFaqDocument {}
}

namespace Tech\Various\Content\Models\Faq{
/**
 * @property string $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqGroup whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperFaqGroup {}
}

namespace Tech\Various\Content\Models\Faq{
/**
 * @property int $id
 * @property string $title
 * @property string|null $content
 * @property string $faq_id
 * @property string $locale
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqTranslation whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqTranslation whereFaqId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FaqTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperFaqTranslation {}
}

namespace Tech\Various\Content\Models\Faq{
/**
 * @property int $id
 * @property string $page_section_builder_id
 * @property string $faq_group_id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderFaqGroup newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderFaqGroup newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderFaqGroup query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderFaqGroup whereFaqGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderFaqGroup whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderFaqGroup wherePageSectionBuilderId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPageSectionBuilderFaqGroup {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property string $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $tab_count
 * @property string|null $tab_mobile_type
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Information\InformationItem> $items
 * @property-read int|null $items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Information\InformationTabSort> $sorts
 * @property-read int|null $sorts_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information whereTabCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information whereTabMobileType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Information whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformation {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property string $id
 * @property bool $active
 * @property string|null $type
 * @property int $sort
 * @property string $information_id
 * @property string $information_tab_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $template
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Banners\Banner> $banners
 * @property-read int|null $banners_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Benefits\Benefit> $benefits
 * @property-read int|null $benefits_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Documents\Document> $documents
 * @property-read int|null $documents_count
 * @property-read \Tech\Various\Content\Models\Information\Information $information
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Information\Information> $informations
 * @property-read int|null $informations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Partner\Partner> $partners
 * @property-read int|null $partners_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Programs\Program> $programs
 * @property-read int|null $programs_count
 * @property-read \Tech\Various\Content\Models\Information\InformationTab $tab
 * @property-read \Tech\Various\Content\Models\Information\InformationItemTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Information\InformationItemTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Information\InformationItemTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Information\InformationItemTranslation> $translations
 * @property-read int|null $translations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\UniversalCards\UniversalCardSectionCategory> $universalCardCategory
 * @property-read int|null $universal_card_category_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem entityFilter(\Tech\MainKernel\Filters\FilterInterface $filter)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem whereInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem whereInformationTabId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem whereTemplate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItem whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationItem {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property int $id
 * @property string $information_item_id
 * @property string $banner_id
 * @property string|null $template
 * @property int $sort
 * @property-read \Tech\Various\Content\Models\Banners\Banner $banner
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner whereBannerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner whereInformationItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemBanner whereTemplate($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationItemBanner {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property int $id
 * @property string $information_item_id
 * @property string $document_id
 * @property int $sort
 * @property-read \Tech\Various\Content\Models\Documents\Document $document
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument whereDocumentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument whereInformationItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemDocument whereSort($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationItemDocument {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property int $id
 * @property string $information_item_id
 * @property string $information_id
 * @property string|null $template
 * @property int $sort
 * @property-read \Tech\Various\Content\Models\Information\Information $information
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation whereInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation whereInformationItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemInformation whereTemplate($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationItemInformation {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property int $id
 * @property string $information_item_id
 * @property string $program_id
 * @property int $sort
 * @property string|null $template
 * @property-read \Tech\Various\Content\Models\Programs\Program $program
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram whereInformationItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram whereProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemProgram whereTemplate($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationItemProgram {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property int $id
 * @property array<array-key, mixed>|null $data
 * @property string $information_item_id
 * @property string $locale
 * @property array<array-key, mixed>|null $settings
 * @property array<array-key, mixed>|null $content
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemTranslation whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemTranslation whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemTranslation whereInformationItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemTranslation whereSettings($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationItemTranslation {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property int $id
 * @property string $information_item_id
 * @property string $universal_card_category_id
 * @property string|null $template
 * @property int $sort
 * @property-read \Tech\Various\Content\Models\UniversalCards\UniversalCardSectionCategory $universalCardCategory
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory whereInformationItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory whereTemplate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationItemUniversalCardCategory whereUniversalCardCategoryId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationItemUniversalCardCategory {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property string $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $template
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Information\InformationItem> $items
 * @property-read int|null $items_count
 * @property-read \Tech\Various\Content\Models\Information\InformationTabTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Information\InformationTabTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Information\InformationTabTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Information\InformationTabTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab whereTemplate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTab whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationTab {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property string $id
 * @property string $information_id
 * @property string $information_tab_id
 * @property int $sort
 * @property bool $active
 * @property-read string $title
 * @property-read \Tech\Various\Content\Models\Information\Information $information
 * @property-read \Tech\Various\Content\Models\Information\InformationTab $tab
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort whereInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort whereInformationTabId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabSort whereSort($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationTabSort {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property int $id
 * @property string $title
 * @property string $information_tab_id
 * @property string $locale
 * @property string|null $subtitle
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabTranslation whereInformationTabId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabTranslation whereSubtitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InformationTabTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInformationTabTranslation {}
}

namespace Tech\Various\Content\Models\Information{
/**
 * @property int $id
 * @property string $page_section_builder_id
 * @property string $information_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation whereInformationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation wherePageSectionBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderInformation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPageSectionBuilderInformation {}
}

namespace Tech\Various\Content\Models\News{
/**
 * @property string $news_id
 * @property string $news_tag_id
 * @property int $sort
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int $id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag whereNewsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag whereNewsTagId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsNewsTag whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperNewsNewsTag {}
}

namespace Tech\Various\Content\Models\News{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $color
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\News\News> $news
 * @property-read int|null $news_count
 * @property-read mixed $title
 * @property-read \Tech\Various\Content\Models\News\NewsTagTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\News\NewsTagTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\News\NewsTagTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\News\NewsTagTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTag whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperNewsTag {}
}

namespace Tech\Various\Content\Models\News{
/**
 * @property int $id
 * @property string $title
 * @property string $news_tag_id
 * @property string $locale
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $icon
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTagTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTagTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTagTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTagTranslation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTagTranslation whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTagTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTagTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTagTranslation whereNewsTagId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTagTranslation whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTagTranslation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperNewsTagTranslation {}
}

namespace Tech\Various\Content\Models\News{
/**
 * @property int $id
 * @property string $title
 * @property string|null $short_description
 * @property string|null $description
 * @property \Carbon\CarbonImmutable|null $date
 * @property string $news_id
 * @property string $locale
 * @property array<array-key, mixed>|null $content
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation whereNewsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation whereShortDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NewsTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperNewsTranslation {}
}

namespace Tech\Various\Content\Models\Offers{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property string $type
 * @property string $offer_category_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Various\Content\Models\Offers\OfferCategory $offer_category
 * @property-read \Tech\Various\Content\Models\Offers\OfferTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Offers\OfferTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Offers\OfferTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Offers\OfferTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer whereOfferCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Offer whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperOffer {}
}

namespace Tech\Various\Content\Models\Offers{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property string $page_section_builder_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder $section
 * @property-read \Tech\Various\Content\Models\Offers\OfferCategoryTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Offers\OfferCategoryTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Offers\OfferCategoryTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Offers\OfferCategoryTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory wherePageSectionBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperOfferCategory {}
}

namespace Tech\Various\Content\Models\Offers{
/**
 * @property int $id
 * @property string $title
 * @property string $offer_category_id
 * @property string $locale
 * @property array<array-key, mixed>|null $data
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategoryTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategoryTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategoryTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategoryTranslation whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategoryTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategoryTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategoryTranslation whereOfferCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferCategoryTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperOfferCategoryTranslation {}
}

namespace Tech\Various\Content\Models\Offers{
/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property array<array-key, mixed>|null $buttons
 * @property string $offer_id
 * @property string $locale
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferTranslation whereButtons($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferTranslation whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferTranslation whereOfferId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OfferTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperOfferTranslation {}
}

namespace Tech\Various\Content\Models\Partner{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $full_title
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Information\InformationItem> $informationItems
 * @property-read int|null $information_items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder> $sections
 * @property-read int|null $sections_count
 * @property-read \Tech\Various\Content\Models\Partner\PartnerTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Partner\PartnerTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Partner\PartnerTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Partner\PartnerTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Partner whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperPartner {}
}

namespace Tech\Various\Content\Models\Partner{
/**
 * @property int $id
 * @property string $title
 * @property string $partner_id
 * @property string $locale
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartnerTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartnerTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartnerTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartnerTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartnerTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartnerTranslation wherePartnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartnerTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperPartnerTranslation {}
}

namespace Tech\Various\Content\Models\Programs{
/**
 * @property int $id
 * @property string $page_section_builder_id
 * @property string $program_id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgram newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgram newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgram query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgram whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgram wherePageSectionBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgram whereProgramId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPageSectionBuilderProgram {}
}

namespace Tech\Various\Content\Models\Programs{
/**
 * @property int $id
 * @property string $section_builder_id
 * @property string $program_category_id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgramCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgramCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgramCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgramCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgramCategory whereProgramCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderProgramCategory whereSectionBuilderId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPageSectionBuilderProgramCategory {}
}

namespace Tech\Various\Content\Models\Programs{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property string|null $program_category_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Various\Content\Models\Programs\ProgramCategories|null $category
 * @property-read string $full_title
 * @property-read \Tech\Various\Content\Models\Programs\ProgramTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Programs\ProgramTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Programs\ProgramTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Programs\ProgramTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program tod()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program whereProgramCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Program whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperProgram {}
}

namespace Tech\Various\Content\Models\Programs{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Various\Content\Models\Programs\Program|null $program
 * @property-read \Tech\Various\Content\Models\Programs\ProgramCategoriesTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\Programs\ProgramCategoriesTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\Programs\ProgramCategoriesTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\Programs\ProgramCategoriesTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategories whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperProgramCategories {}
}

namespace Tech\Various\Content\Models\Programs{
/**
 * @property int $id
 * @property string $title
 * @property string $program_categories_id
 * @property string $locale
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategoriesTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategoriesTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategoriesTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategoriesTranslation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategoriesTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategoriesTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategoriesTranslation whereProgramCategoriesId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategoriesTranslation whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramCategoriesTranslation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperProgramCategoriesTranslation {}
}

namespace Tech\Various\Content\Models\Programs{
/**
 * @property int $id
 * @property string $title
 * @property string|null $short_description
 * @property string|null $description
 * @property string $program_id
 * @property string $locale
 * @property array<array-key, mixed>|null $buttons
 * @property array<array-key, mixed>|null $content
 * @property array<array-key, mixed>|null $settings
 * @property string|null $admin_title
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation whereAdminTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation whereButtons($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation whereProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation whereSettings($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation whereShortDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramTranslation whereTitle($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	final class IdeHelperProgramTranslation {}
}

namespace Tech\Various\Content\Models\ShortCode{
/**
 * @property string $page_section_builder_id
 * @property string $short_code_id
 * @property int $count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderShortCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderShortCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderShortCode query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderShortCode whereCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderShortCode wherePageSectionBuilderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderShortCode whereShortCodeId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPageSectionBuilderShortCode {}
}

namespace Tech\Various\Content\Models\ShortCode{
/**
 * @property string $id
 * @property string $short_code
 * @property string $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Various\Content\Models\ShortCode\PageSectionBuilderShortCode|null $pivot
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder> $sections
 * @property-read int|null $sections_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortCode query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortCode whereShortCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortCode whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortCode whereValue($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperShortCode {}
}

namespace Tech\Various\Content\Models\UniversalCards{
/**
 * @property int $id
 * @property string $page_section_builder_id
 * @property string $category_card_id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderUniversalCardCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderUniversalCardCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderUniversalCardCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderUniversalCardCategory whereCategoryCardId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderUniversalCardCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PageSectionBuilderUniversalCardCategory wherePageSectionBuilderId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPageSectionBuilderUniversalCardCategory {}
}

namespace Tech\Various\Content\Models\UniversalCards{
/**
 * @property string $id
 * @property bool $active
 * @property int $sort
 * @property string|null $icon
 * @property string $universal_card_section_category_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Tech\Various\Content\Models\UniversalCards\UniversalCardSectionCategory $category
 * @property-read \Tech\Various\Content\Models\UniversalCards\UniversalCardTranslation|null $tod
 * @property-read \Tech\Various\Content\Models\UniversalCards\UniversalCardTranslation|null $translation
 * @property-read \Tech\Various\Content\Models\UniversalCards\UniversalCardTranslation|null $translation_or_default
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\UniversalCards\UniversalCardTranslation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard sorted($direction = 'ASC')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard whereUniversalCardSectionCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCard whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperUniversalCard {}
}

namespace Tech\Various\Content\Models\UniversalCards{
/**
 * @property string $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Various\Content\Models\UniversalCards\UniversalCard> $cards
 * @property-read int|null $cards_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder> $pageSectionBuilders
 * @property-read int|null $page_section_builders_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardSectionCategory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperUniversalCardSectionCategory {}
}

namespace Tech\Various\Content\Models\UniversalCards{
/**
 * @property int $id
 * @property string|null $title
 * @property string|null $description
 * @property array<array-key, mixed>|null $buttons
 * @property string $universal_card_id
 * @property string $locale
 * @property array<array-key, mixed>|null $description_list
 * @property string|null $post_description
 * @property-read string $admin_title_or_default
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation whereButtons($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation whereDescriptionList($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation wherePostDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversalCardTranslation whereUniversalCardId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperUniversalCardTranslation {}
}

namespace Orchid\Platform\Models{
/**
 * @property int $id
 * @property string $slug
 * @property string $name
 * @property array<array-key, mixed>|null $permissions
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $keycloak_role_name
 * @property string|null $ldap_group_cn
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Orchid\Platform\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role averageByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role countByDays($startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role countForGroup(string $groupColumn)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role maxByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role minByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role sumByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role valuesByDays(string $value, $startDate = null, $stopDate = null, string $dateColumn = 'created_at')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereKeycloakRoleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereLdapGroupCn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role wherePermissions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperRole {}
}

namespace Orchid\Platform\Models{
/**
 * This class serves as a base model for system users and is not intended
 * for direct use. It is recommended to extend this class when creating
 * custom user models, allowing flexibility in extending functionality
 * and modifying logic.
 * 
 * The main idea is for this class to provide a standard implementation
 * that can be adapted to the specific needs of the application through
 * inheritance. This approach helps avoid modifying the base logic while
 * enabling the addition of unique features and behaviors in derived classes.
 * 
 * Directly using this class may limit future extensibility and lead to
 * unintended changes in the behavior of the entire system.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property array<array-key, mixed>|null $permissions
 * @property string|null $guid
 * @property string|null $domain
 * @property string|null $keycloak_id
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Orchid\Platform\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User averageByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User byAccess(string $permitWithoutWildcard)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User byAnyAccess($permitsWithoutWildcard)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User countByDays($startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User countForGroup(string $groupColumn)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User defaultSort(string $column, string $direction = 'asc')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User filters(?mixed $kit = null, ?\Orchid\Filters\HttpFilter $httpFilter = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User filtersApply(iterable $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User filtersApplySelection($class)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User maxByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User minByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User sumByDays(string $value, $startDate = null, $stopDate = null, ?string $dateColumn = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User valuesByDays(string $value, $startDate = null, $stopDate = null, string $dateColumn = 'created_at')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDomain($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereGuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereKeycloakId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePermissions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperUser {}
}

