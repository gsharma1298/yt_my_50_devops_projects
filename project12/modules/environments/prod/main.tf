locals {
  common_tags = merge(var.tags, {
    Project     = "Terraform-Modules-Project11"
    Environment = var.environment
    ManagedBy   = "Terraform"
  })
}

module "vpc" {
  source = "../../modules/vpc"

  vpc_cidr           = var.vpc_cidr
  public_subnets     = var.public_subnets
  availability_zones = var.availability_zones
  environment        = var.environment
  allowed_ssh_cidr   = var.allowed_ssh_cidr
  tags               = local.common_tags
}

module "ec2" {
  source = "../../modules/ec2"
  count  = var.instance_count

  instance_type = var.instance_type
  instance_name = "${var.environment}-ec2-${count.index + 1}"
  environment   = var.environment
  subnet_id = module.vpc.public_subnet_ids[
    count.index % length(module.vpc.public_subnet_ids)
  ]
  security_group_id = module.vpc.security_group_id
  tags              = local.common_tags
}
